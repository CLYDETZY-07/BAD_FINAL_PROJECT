@csrf

<div class="mb-3">
    <label for="name" class="form-label">Name</label>
    <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $participant->name ?? '') }}" required>
    @error('name')<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="contact_details" class="form-label">Contact details</label>
    <textarea name="contact_details" id="contact_details" class="form-control">{{ old('contact_details', $participant->contact_details ?? '') }}</textarea>
    @error('contact_details')<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="address" class="form-label">Address</label>
    <textarea name="address" id="address" class="form-control">{{ old('address', $participant->address ?? '') }}</textarea>
    @error('address')<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <button class="btn btn-primary" type="submit">Save</button>
    <a href="{{ route('participants.index') }}" class="btn btn-secondary">Cancel</a>
</div>
