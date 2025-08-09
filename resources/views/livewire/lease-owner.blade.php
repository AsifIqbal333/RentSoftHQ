<div>
    @if ($isAdmin)
        <div class="form-group">
            <label>Property Owner</label>
            <select name="owner_id" class="form-control @error('owner_id') is-invalid @enderror"
                wire:model.live="owner_id">
                <option value="">Choose owner</option>
                @foreach ($owners as $owner)
                    <option value="{{ $owner->id }}" @selected(old('owner_id') == $owner->id)>
                        {{ $owner->name . ' (' . $owner?->email . ')' }}
                    </option>
                @endforeach

            </select>
            @error('owner_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    @endif


    <div class="form-group">
        <label>Property</label>
        <select name="property_id" class="form-control @error('property_id') is-invalid @enderror"
            onchange="setAmount(this.value)" @disabled($owner_id === null) wire:model.live="property_id">
            <option value="">-- select --</option>
            @foreach ($properties as $property)
                <option value="{{ $property->id }}" @selected(old('property_id') === $property->id)>
                    {{ $property->location }}</option>
            @endforeach
        </select>
        @error('property_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label>Tenant Name</label>
        <select name="tenant_id" class="form-control @error('tenant_id') is-invalid @enderror"
            @disabled($owner_id === null) wire:model.live="tenant_id">
            <option value="">-- select --</option>
            @foreach ($tenants as $tenant)
                <option value="{{ $tenant->id }}" @selected(old('tenant_id') === $tenant->id)>
                    {{ $tenant->fullname }}</option>
            @endforeach
        </select>
        @error('tenant_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
