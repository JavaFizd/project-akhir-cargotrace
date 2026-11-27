<?php

namespace App\Services;

use App\Models\Setting;
use App\Models\Shipment;
use Carbon\CarbonInterface;

class EtaService
{
    /**
     * Evaluate deterministic ETA & delay rules for a shipment.
     *
     * @return array{
     *     is_delayed: bool,
     *     delay_hours: int,
     *     delay_severity: ?string,
     *     exceeds_threshold: bool,
     *     threshold_hours: int,
     *     comparison_label: string,
     *     expected_arrival: string,
     *     compared_arrival: string,
     *     delay_reason: string
     * }
     */
    public function evaluate(Shipment $shipment): array
    {
        $thresholdHours = $this->resolveThresholdHours($shipment);

        /** @var CarbonInterface $expected */
        $expected = $shipment->expected_arrival;
        $isDelivered = $shipment->current_status === Shipment::STATUS_DELIVERED && $shipment->actual_arrival !== null;

        /** @var CarbonInterface $compared */
        $compared = $isDelivered ? $shipment->actual_arrival : $shipment->estimated_arrival;
        $comparisonLabel = $isDelivered ? 'Actual Arrival' : 'Estimated Arrival (ETA)';

        $diffSeconds = $compared->getTimestamp() - $expected->getTimestamp();
        $delayHours = $diffSeconds > 0 ? (int) ceil($diffSeconds / 3600) : 0;
        $isDelayed = $delayHours > 0;
        $exceedsThreshold = $delayHours >= $thresholdHours;
        $severity = $this->classifySeverity($delayHours);

        $reason = $isDelayed
            ? sprintf(
                '%s (%s) exceeds Expected Arrival (%s) by %d hour(s). Severity: %s (Rule: 0-6h LOW, >6-24h MEDIUM, >24h HIGH). Active delay threshold: %dh (%s).',
                $comparisonLabel,
                $compared->format('Y-m-d H:i \U\T\C'),
                $expected->format('Y-m-d H:i \U\T\C'),
                $delayHours,
                $severity ?? 'LOW',
                $thresholdHours,
                $exceedsThreshold ? 'Threshold Breached' : 'Within Grace Threshold',
            )
            : sprintf(
                'On schedule: %s (%s) is within Expected Arrival (%s). Active delay threshold: %dh.',
                $comparisonLabel,
                $compared->format('Y-m-d H:i \U\T\C'),
                $expected->format('Y-m-d H:i \U\T\C'),
                $thresholdHours,
            );

        return [
            'is_delayed' => $isDelayed,
            'delay_hours' => $delayHours,
            'delay_severity' => $severity,
            'exceeds_threshold' => $exceedsThreshold,
            'threshold_hours' => $thresholdHours,
            'comparison_label' => $comparisonLabel,
            'expected_arrival' => $expected->toIso8601String(),
            'compared_arrival' => $compared->toIso8601String(),
            'delay_reason' => $reason,
        ];
    }

    public function syncShipmentDelayState(Shipment $shipment): Shipment
    {
        $evaluation = $this->evaluate($shipment);

        $shipment->is_delayed = $evaluation['is_delayed'];
        $shipment->delay_hours = $evaluation['delay_hours'];
        $shipment->delay_severity = $evaluation['delay_severity'];
        $shipment->delay_reason = $evaluation['delay_reason'];

        return $shipment;
    }

    public function resolveThresholdHours(Shipment $shipment): int
    {
        if ($shipment->delay_threshold_hours !== null && $shipment->delay_threshold_hours > 0) {
            return (int) $shipment->delay_threshold_hours;
        }

        return max(1, (int) Setting::getValue(
            'delay_threshold_hours',
            config('cargotrace.default_delay_threshold_hours', 12),
        ));
    }

    public function classifySeverity(int $delayHours): ?string
    {
        if ($delayHours <= 0) {
            return null;
        }

        $lowMax = (int) config('cargotrace.severity_rules.low_max_hours', 6);
        $mediumMax = (int) config('cargotrace.severity_rules.medium_max_hours', 24);

        if ($delayHours <= $lowMax) {
            return 'LOW';
        }

        if ($delayHours <= $mediumMax) {
            return 'MEDIUM';
        }

        return 'HIGH';
    }
}
