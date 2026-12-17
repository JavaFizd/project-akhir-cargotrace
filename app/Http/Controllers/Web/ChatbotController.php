<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\Port;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Throwable;

class ChatbotController extends Controller
{
    /**
     * Handle incoming chatbot message and return intelligent logistics telemetry response
     */
    public function sendMessage(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:500'],
        ]);

        $user = Auth::user();
        $rawMessage = trim($validated['message']);
        $lowerMsg = strtolower($rawMessage);

        $reply = $this->generateResponse($rawMessage, $lowerMsg, $user);

        return response()->json([
            'success' => true,
            'data' => $reply,
        ]);
    }

    /**
     * Dispatch NLP rule-based response generator
     */
    private function generateResponse(string $raw, string $msg, ?User $user): array
    {
        // 1. Direct Shipment Tracking (e.g. CT-2026-9041 or "cek resi")
        if (preg_match('/(CT-\d{4}-\d{4})/i', $raw, $matches) || preg_match('/(CT-\d+)/i', $raw, $matches)) {
            return $this->handleShipmentSearch($matches[1], $user);
        }

        // 2. Delayed Shipments & Exceptions
        if ($this->containsAny($msg, ['delay', 'terlambat', 'kendala', 'masalah', 'exception', 'badai', 'tertahan', 'macet'])) {
            return $this->handleDelayAndExceptions($user);
        }

        // 3. Port & Maritime Weather Telemetry
        if ($this->containsAny($msg, ['pelabuhan', 'port', 'priok', 'tanjung priok', 'singapore', 'singapura', 'shanghai', 'rotterdam', 'dubai', 'malacca', 'selat malaka', 'cuaca', 'ombak', 'angin', 'dermaga'])) {
            return $this->handlePortWeatherQuery($msg);
        }

        // 4. Country Risk & Macroeconomic Analysis
        if ($this->containsAny($msg, ['risiko', 'risk', 'negara', 'inflasi', 'kurs', 'gdp', 'indonesia', 'china', 'jerman', 'australia', 'amerika', 'usa', 'jepang', 'malaysia'])) {
            return $this->handleCountryRiskQuery($msg);
        }

        // 5. My Shipments / List Tracking
        if ($this->containsAny($msg, ['resi', 'tracking', 'paket saya', 'barang saya', 'pengiriman saya', 'daftar kargo', 'cek status'])) {
            return $this->handleUserShipmentsSummary($user);
        }

        // 6. Role & Help Guidance
        if ($this->containsAny($msg, ['bantuan', 'help', 'panduan', 'cara', 'role', 'admin', 'operator', 'customer'])) {
            return $this->handleHelpGuidance($user);
        }

        // 7. Friendly Greetings
        if ($this->containsAny($msg, ['halo', 'hai', 'hello', 'hi', 'selamat', 'pagi', 'siang', 'sore', 'malam', 'siapa kamu', 'bot'])) {
            return $this->handleGreeting($user);
        }

        // 8. Free Google Gemini AI Synthesis (with live MySQL context when GEMINI_API_KEY is configured)
        if ($geminiReply = $this->askGeminiCopilot($raw, $user)) {
            return $geminiReply;
        }

        // 9. Local Rule-Based Fallback
        return $this->handleFallback();
    }

    /**
     * Query Google Gemini Free Tier API with live MySQL logistics context.
     */
    private function askGeminiCopilot(string $question, ?User $user): ?array
    {
        $apiKey = trim((string) config('services.gemini.key', ''));
        if ($apiKey === '') {
            return null;
        }

        $model = (string) config('services.gemini.model', 'gemini-2.5-flash');
        $timeout = (int) config('services.gemini.timeout', 12);

        $shipmentQuery = Shipment::query();
        if ($user && $user->isCustomer()) {
            $shipmentQuery->where('customer_id', $user->id);
        }

        $totalShipments = (clone $shipmentQuery)->count();
        $delayedCount = (clone $shipmentQuery)->where('is_delayed', true)->count();
        $inTransitCount = (clone $shipmentQuery)->where('current_status', 'IN_TRANSIT')->count();
        $deliveredCount = (clone $shipmentQuery)->where('current_status', 'DELIVERED')->count();

        $topPorts = Port::query()
            ->where('is_strategic_hub', true)
            ->orderBy('name')
            ->limit(6)
            ->get(['unlocode', 'name', 'congestion_level'])
            ->map(static fn (Port $p): string => "{$p->unlocode} ({$p->name}: {$p->congestion_level})")
            ->implode(', ');

        $role = $user?->role ?? 'GUEST';
        $userName = $user?->name ?? 'Pengguna';

        $systemPrompt = "Anda adalah FizdTrack AI Copilot, asisten logistik global yang ringkas, ramah, dan menjawab dalam bahasa pengguna (Indonesia/Inggris).\n"
            ."Konteks Pengguna: {$userName} (Role: {$role}).\n"
            ."Data Live MySQL: Total Pengiriman={$totalShipments}, Dalam Perjalanan={$inTransitCount}, Terlambat/Delay={$delayedCount}, Terkirim={$deliveredCount}.\n"
            ."Hub Pelabuhan Strategis: {$topPorts}.\n"
            ."Aturan: Jawab singkat (maksimal 4 kalimat), akurat sesuai konteks di atas, jangan mengarang nomor resi fiktif.";

        try {
            $response = Http::timeout($timeout)
                ->acceptJson()
                ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}", [
                    'systemInstruction' => [
                        'parts' => [['text' => $systemPrompt]],
                    ],
                    'contents' => [
                        ['role' => 'user', 'parts' => [['text' => $question]]],
                    ],
                    'generationConfig' => [
                        'temperature' => 0.4,
                        'maxOutputTokens' => 300,
                    ],
                ]);

            if (! $response->successful()) {
                return null;
            }

            $text = trim((string) data_get($response->json(), 'candidates.0.content.parts.0.text', ''));
            if ($text === '') {
                return null;
            }

            return [
                'type' => 'text',
                'text' => $text,
                'suggestions' => ['Cek Kargo Terkendala', 'Cuaca Tanjung Priok', 'Risiko Indonesia', 'Daftar Kargo Saya'],
            ];
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * Handle single shipment search
     */
    private function handleShipmentSearch(string $shipmentNumber, ?User $user): array
    {
        $query = Shipment::with(['carrier', 'originLocation', 'destinationLocation', 'currentLocation', 'latestTrackingEvent']);

        if ($user && $user->isCustomer()) {
            $query->where('customer_id', $user->id);
        }

        $shipment = $query->where('shipment_number', 'LIKE', "%{$shipmentNumber}%")->first();

        if (!$shipment) {
            return [
                'type' => 'text',
                'text' => "🔍 Nomor pengiriman **{$shipmentNumber}** tidak ditemukan atau Anda tidak memiliki hak akses untuk data tersebut.",
                'suggestions' => ['Daftar Kargo Saya', 'Cek Kargo Terkendala', 'Bantuan Resi'],
            ];
        }

        $statusColor = match ($shipment->current_status) {
            'DELIVERED' => '#10b981',
            'IN_TRANSIT' => '#38bdf8',
            'PICKED_UP' => '#f59e0b',
            default => '#94a3b8',
        };

        $modeIcon = match (strtoupper($shipment->carrier?->mode ?? 'SEA')) {
            'AIR' => '✈️ Udara',
            'LAND' => '🚛 Darat',
            default => '🚢 Kapal Laut',
        };

        $delayText = $shipment->is_delayed
            ? "<span class='inline-block px-2 py-0.5 rounded text-[11px] font-bold bg-rose-500/25 text-rose-300 border border-rose-500/40'>⚠ DELAYED (+{$shipment->delay_hours} Jam)</span>"
            : "<span class='inline-block px-2 py-0.5 rounded text-[11px] font-bold bg-emerald-500/20 text-emerald-300'>✓ Tepat Waktu (On Schedule)</span>";

        $html = "
            <div class='space-y-2 text-xs'>
                <div class='flex items-center justify-between pb-1.5 border-b border-slate-700/60'>
                    <strong class='text-sky-300 font-mono text-sm'>{$shipment->shipment_number}</strong>
                    <span style='color: {$statusColor};' class='font-bold uppercase tracking-wider text-[11px]'>● {$shipment->current_status}</span>
                </div>
                <div class='grid grid-cols-2 gap-1.5 text-slate-300 text-[11px]'>
                    <div><b>Moda:</b> {$modeIcon}</div>
                    <div><b>Carrier:</b> " . e($shipment->carrier?->name ?? 'N/A') . "</div>
                    <div><b>Asal:</b> " . e($shipment->originLocation?->name ?? 'Origin') . "</div>
                    <div><b>Tujuan:</b> " . e($shipment->destinationLocation?->name ?? 'Destination') . "</div>
                    <div><b>ETA:</b> " . ($shipment->estimated_arrival?->format('d M Y, H:i') ?? 'TBA') . "</div>
                    <div><b>Kondisi:</b> {$delayText}</div>
                </div>
                <div class='mt-1 p-2 rounded-lg bg-slate-900/80 border border-slate-800 text-[11px] text-slate-400'>
                    📍 <b>Posisi Terkini:</b> <span class='text-sky-200'>" . e($shipment->current_location_name ?? 'In Transit Corridor') . "</span>
                </div>
                <div class='pt-1'>
                    <a href='/shipments/{$shipment->id}' class='inline-flex items-center gap-1 font-bold text-sky-400 hover:text-sky-300 hover:underline'>
                        Buka Timeline & Peta Interaktif →
                    </a>
                </div>
            </div>
        ";

        return [
            'type' => 'card',
            'html' => $html,
            'suggestions' => ['Cek Kargo Terkendala', 'Cuaca Selat Malaka', 'Daftar Kargo Saya'],
        ];
    }

    /**
     * Handle Delayed & Exception Shipments
     */
    private function handleDelayAndExceptions(?User $user): array
    {
        $query = Shipment::with(['carrier', 'originLocation', 'destinationLocation'])
            ->where('is_delayed', true);

        if ($user && $user->isCustomer()) {
            $query->where('customer_id', $user->id);
        }

        $delayed = $query->limit(4)->get();
        $totalDelayed = $query->count();

        if ($delayed->isEmpty()) {
            return [
                'type' => 'text',
                'text' => "🟢 **Kabar Baik!** Saat ini seluruh pengiriman Anda berjalan lancar sesuai estimasi jadwal (SLA), tidak ada kargo yang terdeteksi keterlambatan.",
                'suggestions' => ['Daftar Kargo Saya', 'Cuaca Pelabuhan', 'Peta Rute Global'],
            ];
        }

        $itemsHtml = '';
        foreach ($delayed as $s) {
            $itemsHtml .= "
                <div class='p-2 rounded-lg bg-rose-950/40 border border-rose-500/30 text-xs space-y-1'>
                    <div class='flex justify-between items-center'>
                        <a href='/shipments/{$s->id}' class='font-mono font-bold text-rose-300 hover:underline'>{$s->shipment_number}</a>
                        <span class='text-[10px] px-1.5 py-0.2 rounded bg-rose-500/30 text-rose-200 font-bold'>+{$s->delay_hours}h</span>
                    </div>
                    <div class='text-[11px] text-slate-300'>
                        " . e($s->originLocation?->code) . " ➔ " . e($s->destinationLocation?->code) . " • " . e($s->carrier?->name) . "
                    </div>
                    <p class='text-[10px] text-rose-200/80 italic'>Alasan: " . e($s->delay_reason ?? 'Cuaca laut ekstrem / Kendala operasional') . "</p>
                </div>
            ";
        }

        $html = "
            <div class='space-y-2 text-xs'>
                <div class='flex items-center gap-1.5 text-rose-400 font-bold'>
                    <span>⚠️</span>
                    <span>Terdeteksi <b>{$totalDelayed} Pengiriman</b> Mengalami Keterlambatan:</span>
                </div>
                <div class='space-y-1.5'>
                    {$itemsHtml}
                </div>
                <p class='text-[10px] text-slate-400 pt-1'>
                    Klik salah satu nomor resi di atas untuk membuka investigasi dan tindak lanjut logistik.
                </p>
            </div>
        ";

        return [
            'type' => 'card',
            'html' => $html,
            'suggestions' => ['Cuaca Pelabuhan', 'Lihat Peta Rute', 'Bantuan Operator'],
        ];
    }

    /**
     * Handle Port & Weather Telemetry Query
     */
    private function handlePortWeatherQuery(string $msg): array
    {
        $needle = 'priok';
        if (str_contains($msg, 'singap')) $needle = 'singapore';
        elseif (str_contains($msg, 'shanghai')) $needle = 'shanghai';
        elseif (str_contains($msg, 'rotterdam')) $needle = 'rotterdam';
        elseif (str_contains($msg, 'dubai') || str_contains($msg, 'jebel')) $needle = 'jebel ali';
        elseif (str_contains($msg, 'malacca') || str_contains($msg, 'malaka')) $needle = 'malacca';
        elseif (str_contains($msg, 'priok') || str_contains($msg, 'jakarta')) $needle = 'tanjung priok';

        $port = Port::where('name', 'LIKE', "%{$needle}%")
            ->orWhere('unlocode', 'LIKE', "%{$needle}%")
            ->first() ?? Port::where('is_strategic_hub', true)->first();

        if (!$port) {
            return [
                'type' => 'text',
                'text' => '⚓ Informasi pelabuhan tidak ditemukan. Silakan sebutkan nama seperti **Tanjung Priok**, **Singapore**, **Shanghai**, atau **Rotterdam**.',
                'suggestions' => ['Cuaca Tanjung Priok', 'Pelabuhan Singapore', 'Pelabuhan Shanghai'],
            ];
        }

        $weather = $port->weather_snapshot ?? [];
        $temp = $weather['temperature_c'] ?? 29.5;
        $wind = $weather['wind_speed_kmh'] ?? 18.2;
        $cond = $weather['condition'] ?? 'Cerah Berawan';
        $wave = $weather['wave_height_m'] ?? 1.2;

        $congColor = match ($port->congestion_level) {
            'HIGH' => 'text-rose-400',
            'MODERATE' => 'text-amber-400',
            default => 'text-emerald-400',
        };

        $html = "
            <div class='space-y-2 text-xs'>
                <div class='flex items-center justify-between pb-1 border-b border-slate-700/60'>
                    <div>
                        <strong class='text-sky-300 text-sm'>⚓ " . e($port->name) . "</strong>
                        <span class='block text-[10px] text-slate-400 font-mono'>" . e($port->unlocode) . " • " . e($port->country_name) . "</span>
                    </div>
                    <span class='text-[11px] font-bold {$congColor}'>Kepadatan: " . e($port->congestion_level) . "</span>
                </div>
                <div class='grid grid-cols-2 gap-1.5 p-2 rounded-lg bg-sky-950/30 border border-sky-400/20 text-[11px]'>
                    <div>🌡️ <b>Suhu:</b> {$temp}°C</div>
                    <div>💨 <b>Angin:</b> {$wind} km/h</div>
                    <div>🌊 <b>Tinggi Ombak:</b> {$wave} m</div>
                    <div>🌤️ <b>Kondisi:</b> " . e($cond) . "</div>
                </div>
                <div class='text-[11px] text-slate-300'>
                    <b>Kapasitas Dermaga:</b> " . e($port->harbor_size) . " • Zona Waktu: " . e($port->timezone) . "
                </div>
                <a href='/intelligence/weather?search=" . urlencode($port->unlocode) . "' class='inline-block pt-1 font-bold text-sky-400 hover:underline'>
                    Pantau Jadwal Kapal Sandar →
                </a>
            </div>
        ";

        return [
            'type' => 'card',
            'html' => $html,
            'suggestions' => ['Pelabuhan Singapore', 'Pelabuhan Shanghai', 'Cek Kargo Terkendala'],
        ];
    }

    /**
     * Handle Country Risk & Macroeconomic Telemetry
     */
    private function handleCountryRiskQuery(string $msg): array
    {
        $iso = 'ID';
        if (str_contains($msg, 'china') || str_contains($msg, 'tiongkok')) $iso = 'CN';
        elseif (str_contains($msg, 'jerman') || str_contains($msg, 'germany')) $iso = 'DE';
        elseif (str_contains($msg, 'amerika') || str_contains($msg, 'usa') || str_contains($msg, 'us')) $iso = 'US';
        elseif (str_contains($msg, 'jepang') || str_contains($msg, 'japan')) $iso = 'JP';
        elseif (str_contains($msg, 'australia')) $iso = 'AU';
        elseif (str_contains($msg, 'singap')) $iso = 'SG';
        elseif (str_contains($msg, 'malaysia')) $iso = 'MY';

        $country = Country::with('latestRiskScore')->where('iso2', $iso)->first();

        if (!$country) {
            return [
                'type' => 'text',
                'text' => '🌐 Data negara tidak ditemukan. Coba ketik nama negara seperti **Indonesia**, **China**, **Jerman**, atau **Australia**.',
                'suggestions' => ['Risiko Indonesia', 'Risiko China', 'Risiko Jerman'],
            ];
        }

        $risk = $country->latestRiskScore;
        $score = $risk?->total_risk ?? 22.5;
        $level = $risk?->risk_level ?? 'LOW';

        $levelColor = match ($level) {
            'HIGH' => 'text-rose-400 bg-rose-500/20 border-rose-500/40',
            'MEDIUM' => 'text-amber-400 bg-amber-500/20 border-amber-500/40',
            default => 'text-emerald-400 bg-emerald-500/20 border-emerald-500/40',
        };

        $html = "
            <div class='space-y-2 text-xs'>
                <div class='flex items-center justify-between pb-1 border-b border-slate-700/60'>
                    <div class='flex items-center gap-2'>
                        <span class='text-xl leading-none'>{$country->flag_emoji}</span>
                        <div>
                            <strong class='text-white text-sm'>" . e($country->name) . "</strong>
                            <span class='block text-[10px] text-slate-400 font-mono'>{$country->iso2} • {$country->currency_code} ({$country->currency_symbol})</span>
                        </div>
                    </div>
                    <span class='px-2 py-0.5 rounded text-[11px] font-bold border {$levelColor}'>
                        {$level} (" . number_format((float)$score, 1) . "/100)
                    </span>
                </div>
                <div class='grid grid-cols-2 gap-1.5 p-2 rounded-lg bg-slate-900/80 border border-slate-800 text-[11px] text-slate-300'>
                    <div>📈 <b>Inflasi:</b> {$country->inflation_pct}%</div>
                    <div>💵 <b>Mata Uang:</b> {$country->currency_code}</div>
                    <div>👥 <b>Populasi:</b> " . number_format($country->population / 1000000, 1) . " Juta</div>
                    <div>🏛️ <b>Ibukota:</b> " . e($country->capital) . "</div>
                </div>
                <a href='/intelligence/countries?country={$country->iso2}' class='inline-block pt-1 font-bold text-sky-400 hover:underline'>
                    Buka Dashboard Intelijen Lengkap →
                </a>
            </div>
        ";

        return [
            'type' => 'card',
            'html' => $html,
            'suggestions' => ['Risiko China', 'Risiko Jerman', 'Cek Kargo Terkendala'],
        ];
    }

    /**
     * User Shipments Summary
     */
    private function handleUserShipmentsSummary(?User $user): array
    {
        $query = Shipment::with(['carrier', 'originLocation', 'destinationLocation'])->latest();

        if ($user && $user->isCustomer()) {
            $query->where('customer_id', $user->id);
        }

        $shipments = $query->limit(3)->get();

        if ($shipments->isEmpty()) {
            return [
                'type' => 'text',
                'text' => '📦 Anda belum memiliki pengiriman terdaftar dalam sistem.',
                'suggestions' => ['Bantuan Pembuatan Resi', 'Cuaca Pelabuhan', 'Risiko Negara'],
            ];
        }

        $items = '';
        foreach ($shipments as $s) {
            $statusBadge = match ($s->current_status) {
                'DELIVERED' => '<span class="text-emerald-400 font-bold">DELIVERED</span>',
                'IN_TRANSIT' => '<span class="text-sky-400 font-bold">IN_TRANSIT</span>',
                default => "<span class='text-slate-400'>{$s->current_status}</span>",
            };

            $items .= "
                <div class='p-2 rounded bg-slate-900/90 border border-slate-800 flex justify-between items-center text-xs'>
                    <div>
                        <a href='/shipments/{$s->id}' class='font-mono font-bold text-sky-300 hover:underline'>{$s->shipment_number}</a>
                        <p class='text-[10px] text-slate-400'>" . e($s->originLocation?->code) . " ➔ " . e($s->destinationLocation?->code) . "</p>
                    </div>
                    <div>{$statusBadge}</div>
                </div>
            ";
        }

        $html = "
            <div class='space-y-2 text-xs'>
                <p class='font-bold text-sky-300'>📦 Pengiriman Terbaru Anda:</p>
                <div class='space-y-1.5'>
                    {$items}
                </div>
                <div class='pt-1'>
                    <a href='/shipments' class='font-semibold text-sky-400 hover:underline'>Lihat Semua Daftar Pengiriman →</a>
                </div>
            </div>
        ";

        return [
            'type' => 'card',
            'html' => $html,
            'suggestions' => ['Cek Kargo Terkendala', 'Cuaca Pelabuhan', 'Risiko Indonesia'],
        ];
    }

    /**
     * Help & Guidance
     */
    private function handleHelpGuidance(?User $user): array
    {
        $roleName = $user ? $user->role : 'Tamu';
        $text = "Halo! Anda sedang login sebagai **{$roleName}**. Berikut panduan praktis yang bisa Anda lakukan:
- **Cek Resi:** Ketik nomor resi seperti `CT-2026-9041` untuk melacak rute & posisi langsung kapal/truk/pesawat.
- **Deteksi Kendala:** Ketik `cek delay` untuk melihat pengiriman yang tertahan atau terhambat cuaca.
- **Cuaca & Pelabuhan:** Ketik `cuaca Tanjung Priok` atau `cuaca Singapore` untuk memantau data maritim live.
- **Risiko Negara:** Ketik `risiko China` atau `risiko Jerman` untuk melihat inflasi dan skor risiko global.";

        return [
            'type' => 'text',
            'text' => $text,
            'suggestions' => ['Cek Kargo Terkendala', 'Cuaca Tanjung Priok', 'Risiko Indonesia'],
        ];
    }

    /**
     * Greetings
     */
    private function handleGreeting(?User $user): array
    {
        $name = $user ? $user->name : 'Rekan Logistik';
        return [
            'type' => 'text',
            'text' => "👋 Halo **{$name}**! Saya **FizdTrack AI Copilot**, asisten intelijen logistik & pelacakan kargo Anda. Ada yang bisa saya bantu pantau hari ini?",
            'suggestions' => ['Cek Kargo Terkendala', 'Daftar Kargo Saya', 'Cuaca Tanjung Priok', 'Risiko Negara'],
        ];
    }

    /**
     * Fallback message
     */
    private function handleFallback(): array
    {
        return [
            'type' => 'text',
            'text' => "🤖 Maaf, saya belum memahami instruksi tersebut. Anda bisa mencoba salah satu perintah cepat di bawah ini atau memasukkan nomor resi seperti `CT-2026-9041`:",
            'suggestions' => ['Cek Kargo Terkendala', 'Cuaca Tanjung Priok', 'Risiko Indonesia', 'Daftar Kargo Saya'],
        ];
    }

    private function containsAny(string $haystack, array $needles): bool
    {
        foreach ($needles as $needle) {
            if (str_contains($haystack, $needle)) {
                return true;
            }
        }
        return false;
    }
}
