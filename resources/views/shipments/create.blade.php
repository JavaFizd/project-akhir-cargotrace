@extends('layouts.app')

@section('title', __('cargotrace.new_shipment'))

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-white">Register New Global Shipment</h1>
            <p class="mt-1 text-xs text-slate-300">Creates initial CREATED lifecycle record, deterministic ETA evaluation, cargo manifest items, and origin checkpoint.</p>
        </div>
        <a href="{{ route('shipments.index') }}" class="btn-secondary text-xs">← Back to Shipments</a>
    </div>

    <form method="POST" action="{{ route('shipments.store') }}" class="glass-panel rounded-3xl p-6 space-y-6">
        @csrf

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <div>
                <label class="navy-label">Shipment Number (Optional Auto-Generate)</label>
                <input type="text" name="shipment_number" value="{{ old('shipment_number') }}" placeholder="e.g. CT-2026-2001" class="navy-input notranslate">
            </div>

            <div>
                <label class="navy-label">Reference / BL / AWB No.</label>
                <input type="text" name="reference_number" value="{{ old('reference_number') }}" placeholder="e.g. BL-MAERSK-8821" class="navy-input notranslate">
            </div>

            <div>
                <label class="navy-label">Customer / Importer Company *</label>
                <select name="customer_id" required class="navy-input">
                    <option value="">-- Select Customer --</option>
                    @foreach ($customers as $cust)
                        <option value="{{ $cust->id }}" @selected((string) old('customer_id', request('customer_id')) === (string) $cust->id)>
                            {{ $cust->company_name ?? $cust->name }} ({{ $cust->email }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="navy-label">Carrier / Forwarder *</label>
                <select name="carrier_id" required class="navy-input">
                    <option value="">-- Select Carrier --</option>
                    @foreach ($carriers as $carrier)
                        <option value="{{ $carrier->id }}" @selected((string) old('carrier_id') === (string) $carrier->id)>
                            {{ $carrier->name }} [{{ $carrier->mode }}]
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="navy-label">Origin Facility / Port *</label>
                <select name="origin_location_id" required class="navy-input">
                    <option value="">-- Select Origin --</option>
                    @foreach ($locations as $loc)
                        <option value="{{ $loc->id }}" @selected((string) old('origin_location_id', request('origin_location_id')) === (string) $loc->id)>
                            [{{ $loc->code }}] {{ $loc->name }} ({{ $loc->country_name }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="navy-label">Destination Facility / Port *</label>
                <select name="destination_location_id" required class="navy-input">
                    <option value="">-- Select Destination --</option>
                    @foreach ($locations as $loc)
                        <option value="{{ $loc->id }}" @selected((string) old('destination_location_id', request('destination_location_id')) === (string) $loc->id)>
                            [{{ $loc->code }}] {{ $loc->name }} ({{ $loc->country_name }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="navy-label">Cargo Type *</label>
                <input type="text" name="cargo_type" value="{{ old('cargo_type', request('cargo_type', 'Industrial Electronics & Sensors')) }}" required class="navy-input">
            </div>

            <div>
                <label class="navy-label">Incoterms</label>
                <select name="incoterms" class="navy-input notranslate">
                    @foreach (['CIF', 'FOB', 'CFR', 'DAP', 'DDP', 'FCA', 'EXW'] as $term)
                        <option value="{{ $term }}" @selected(old('incoterms', 'CIF') === $term)>{{ $term }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="navy-label">Custom Delay Threshold (Hours)</label>
                <input type="number" name="delay_threshold_hours" value="{{ old('delay_threshold_hours', 12) }}" min="1" max="168" class="navy-input notranslate">
            </div>

            <div>
                <label class="navy-label">Weight (kg) *</label>
                <input type="number" step="0.01" min="0.1" name="weight_kg" value="{{ old('weight_kg', request('weight_kg', 4500)) }}" required class="navy-input notranslate">
            </div>

            <div>
                <label class="navy-label">Volume (CBM) *</label>
                <input type="number" step="0.01" min="0.01" name="volume_cbm" value="{{ old('volume_cbm', 18.5) }}" required class="navy-input notranslate">
            </div>

            <div>
                <label class="navy-label">Declared Value (USD)</label>
                <input type="number" step="0.01" min="0" name="declared_value_usd" value="{{ old('declared_value_usd', 65000) }}" class="navy-input notranslate">
            </div>

            <div>
                <label class="navy-label">Expected Departure *</label>
                <input type="datetime-local" name="expected_departure" value="{{ old('expected_departure', now()->addHours(4)->format('Y-m-d\TH:i')) }}" required class="navy-input notranslate">
            </div>

            <div>
                <label class="navy-label">Expected Arrival (SLA) *</label>
                <input type="datetime-local" name="expected_arrival" value="{{ old('expected_arrival', now()->addDays(14)->format('Y-m-d\TH:i')) }}" required class="navy-input notranslate">
            </div>

            <div>
                <label class="navy-label">Estimated Arrival (Current ETA)</label>
                <input type="datetime-local" name="estimated_arrival" value="{{ old('estimated_arrival', now()->addDays(14)->format('Y-m-d\TH:i')) }}" class="navy-input notranslate">
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <label class="navy-label">Cargo Description</label>
                <textarea name="cargo_description" rows="2" class="navy-input" placeholder="Detailed packing list & temperature/handling notes...">{{ old('cargo_description') }}</textarea>
            </div>
            <div>
                <label class="navy-label">Operational Notes</label>
                <textarea name="notes" rows="2" class="navy-input" placeholder="Customs broker or priority lane remarks...">{{ old('notes') }}</textarea>
            </div>
        </div>

        {{-- Cargo Line Items --}}
        <div class="rounded-2xl border border-slate-400/15 bg-ocean-950/60 p-4">
            <div class="mb-3 flex items-center justify-between">
                <h3 class="text-sm font-bold text-white">Cargo Manifest Items</h3>
                <button type="button" onclick="addCargoItemRow()" class="btn-secondary py-1.5 text-xs">+ Add Item Row</button>
            </div>
            <div id="cargo-items-container" class="space-y-2.5">
                <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-6">
                    <input type="text" name="items[0][name]" placeholder="Item Name *" class="navy-input text-xs sm:col-span-2" value="CNC Servo Actuator Modules">
                    <input type="text" name="items[0][sku]" placeholder="SKU" class="navy-input notranslate text-xs" value="IND-901">
                    <input type="number" name="items[0][quantity]" placeholder="Qty" class="navy-input notranslate text-xs" value="40">
                    <input type="text" name="items[0][unit]" placeholder="Unit" class="navy-input text-xs" value="UNITS">
                    <input type="number" step="0.01" name="items[0][unit_value_usd]" placeholder="USD/unit" class="navy-input notranslate text-xs" value="420">
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('shipments.index') }}" class="btn-secondary">Cancel</a>
            <button type="submit" class="btn-electric">Create Shipment & Compute ETA</button>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    let itemRowIndex = 1;
    function addCargoItemRow() {
        const container = document.getElementById('cargo-items-container');
        const idx = itemRowIndex++;
        const row = document.createElement('div');
        row.className = 'grid grid-cols-1 gap-2.5 sm:grid-cols-6';
        row.innerHTML = `
            <input type="text" name="items[${idx}][name]" placeholder="Item Name" class="navy-input text-xs sm:col-span-2" required>
            <input type="text" name="items[${idx}][sku]" placeholder="SKU" class="navy-input notranslate text-xs">
            <input type="number" name="items[${idx}][quantity]" placeholder="Qty" value="1" min="1" class="navy-input notranslate text-xs" required>
            <input type="text" name="items[${idx}][unit]" placeholder="Unit" value="BOXES" class="navy-input text-xs">
            <input type="number" step="0.01" name="items[${idx}][unit_value_usd]" placeholder="USD/unit" value="100" class="navy-input notranslate text-xs">
        `;
        container.appendChild(row);
    }
</script>
@endpush
