<div class="form-group">
    <label>Property Owner</label>
    <select name="owner_id" class="form-control @error('owner_id') is-invalid @enderror">
        <option value="">Choose owner</option>
        @foreach (owners() as $owner)
            <option value="{{ $owner->id }}" @selected(old('owner_id') == $owner->id)>
                {{ $owner->name . ' (' . $owner?->email . ')' }}
            </option>
        @endforeach

    </select>
    @error('owner_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
