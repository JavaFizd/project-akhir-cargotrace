<?php

namespace App\Services;

use App\Models\Carrier;
use App\Models\RiskScore;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class DashboardMetricsService
{
    /**
     * Build live MySQL KPIs scoped properly by the authenticated user's role.
     *
     * @return array{
     *     total_shipments: int,
     *     in_transit_count: int,
     *     delivered_count: int,
     *     delayed_count: int,
     *     booked_count: int,
     *     picked_up_count: int,
     *     created_count: int,
     *     open_exceptions_count: int,
     *     on_time_rate: float,
     *     delay_rate: float,
     *     exception_rate: float,
     *     avg_delay_hours: float,
     *     global_avg_risk: float,
     *     status_breakdown: array<string, int>,
     *     daily_trend: list<array{date: string, label: string, total: int, delayed: int}>,
     *     carrier_kpis: Collection<int, array<string, mixed>>
     * }
     */
    public function getOverviewMetrics(User $user): array
    {
        $shipmentBase = $this->scopedShipmentQuery($user);

        $total = (clone $shipmentBase)->count();
        $inTransit = (clone $shipmentBase)->where('current_status', Shipment::STATUS_IN_TRANSIT)->count();
        $delivered = (clone $shipmentBase)->where('current_status', Shipment::STATUS_DELIVERED)->count();
        $booked = (clone $shipmentBase)->where('current_status', Shipment::STATUS_BOOKED)->count();
        $pickedUp = (clone $shipmentBase)->where('current_status', Shipment::STATUS_PICKED_UP)->count();
        $created = (clone $shipmentBase)->where('current_status', Shipment::STATUS_CREATED)->count();
        $delayed = (clone $shipmentBase)->where('is_delayed', true)->count();

        $avgDelayHours = (float) ((clone $shipmentBase)->where('is_delayed', true)->avg('delay_hours') ?? 0);

        $exceptionBase = ShipmentException::query()
            ->whereIn('status', ['OPEN', 'INVESTIGATING']);

        if ($user->isCustomer()) {
            $exceptionBase->whereHas('shipment', static fn (Builder $q) => $q->where('customer_id', $user->id));
        }

        $openExceptions = $exceptionBase->count();

        $shipmentsWithExceptions = (clone $shipmentBase)
            ->whereHas('exceptions')
            ->count();

        $onTimeRate = $total > 0 ? round((($total - $delayed) / $total) * 100, 1) : 100.0;
        $delayRate = $total > 0 ? round(($delayed / $total) * 100, 1) : 0.0;
        $exceptionRate = $total > 0 ? round(($shipmentsWithExceptions / $total) * 100, 1) : 0.0;

        $globalAvgRisk = round((float) (RiskScore::query()
            ->whereIn('id', static function ($query): void {
                $query->selectRaw('MAX(id)')->from('risk_scores')->groupBy('country_id');
            })
            ->avg('total_risk') ?? 32.5), 1);

        $dailyTrend = $this->buildDailyTrend($user);
        $carrierKpis = $this->buildCarrierKpis($user);

        return [
            'total_shipments' => $total,
            'in_transit_count' => $inTransit,
            'delivered_count' => $delivered,
            'delayed_count' => $delayed,
            'booked_count' => $booked,
            'picked_up_count' => $pickedUp,
            'created_count' => $created,
            'open_exceptions_count' => $openExceptions,
            'on_time_rate' => $onTimeRate,
            'delay_rate' => $delayRate,
            'exception_rate' => $exceptionRate,
            'avg_delay_hours' => round($avgDelayHours, 1),
            'global_avg_risk' => $globalAvgRisk,
            'status_breakdown' => [
                'CREATED' => $created,
                'BOOKED' => $booked,
                'PICKED_UP' => $pickedUp,
                'IN_TRANSIT' => $inTransit,
                'DELIVERED' => $delivered,
            ],
            'daily_trend' => $dailyTrend,
            'carrier_kpis' => $carrierKpis,
        ];
    }

    private function scopedShipmentQuery(User $user): Builder
    {
        $query = Shipment::query();

        if ($user->isCustomer()) {
            $query->where('customer_id', $user->id);
        }

        return $query;
    }

    /**
     * @return list<array{date: string, label: string, total: int, delayed: int}>
     */
    private function buildDailyTrend(User $user): array
    {
        $days = 10;
        $trend = [];
        $start = now()->subDays($days - 1)->startOfDay();

        $shipments = $this->scopedShipmentQuery($user)
            ->where('created_at', '>=', $start)
            ->get(['id', 'created_at', 'is_delayed']);

        for ($i = 0; $i < $days; $i++) {
            $day = Carbon::parse($start)->addDays($i);
            $dateKey = $day->format('Y-m-d');

            $dayShipments = $shipments->filter(
                static fn (Shipment $s): bool => $s->created_at?->format('Y-m-d') === $dateKey
            );

            $trend[] = [
                'date' => $dateKey,
                'label' => $day->format('d M'),
                'total' => $dayShipments->count(),
                'delayed' => $dayShipments->where('is_delayed', true)->count(),
            ];
        }

        return $trend;
    }

    /**
     * Compute real carrier KPIs directly from database shipments & exceptions.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function buildCarrierKpis(User $user): Collection
    {
        $carriers = Carrier::query()->where('is_active', true)->orderBy('name')->get();

        return $carriers->map(function (Carrier $carrier) use ($user): array {
            $query = Shipment::query()->where('carrier_id', $carrier->id);

            if ($user->isCustomer()) {
                $query->where('customer_id', $user->id);
            }

            $shipments = $query->withCount('exceptions')->get();
            $total = $shipments->count();
            $delayed = $shipments->where('is_delayed', true)->count();
            $withExceptions = $shipments->where('exceptions_count', '>', 0)->count();
            $avgDelay = $delayed > 0 ? round((float) $shipments->where('is_delayed', true)->avg('delay_hours'), 1) : 0.0;
            $onTimeRate = $total > 0 ? round((($total - $delayed) / $total) * 100, 1) : 100.0;
            $exceptionRate = $total > 0 ? round(($withExceptions / $total) * 100, 1) : 0.0;

            return [
                'id' => $carrier->id,
                'code' => $carrier->code,
                'name' => $carrier->name,
                'mode' => $carrier->mode,
                'total_shipments' => $total,
                'delayed_shipments' => $delayed,
                'on_time_rate' => $onTimeRate,
                'avg_delay_hours' => $avgDelay,
                'exception_rate' => $exceptionRate,
            ];
        });
    }
}
