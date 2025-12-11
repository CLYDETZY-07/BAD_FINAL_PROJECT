@csrf

<div class="mb-3">
    <label for="Coordinator_ID" class="form-label">Coordinator</label>
    <select name="Coordinator_ID" id="Coordinator_ID" class="form-select" required>
        <option value="">-- select --</option>
        @foreach($coordinators as $coord)
            <option value="{{ $coord->Coordinator_ID }}" {{ (int)old('Coordinator_ID', $session->Coordinator_ID ?? 0) === $coord->Coordinator_ID ? 'selected' : '' }}>{{ $coord->name }}</option>
        @endforeach
    </select>
    @error('Coordinator_ID')<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="title" class="form-label">Title</label>
    <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $session->title ?? '') }}" required>
    @error('title')<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="date" class="form-label">Date</label>
    <input type="date" name="date" id="date" class="form-control" value="{{ old('date', isset($session) ? $session->date : '') }}" required>
    @error('date')<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="location" class="form-label">Location</label>
    <input type="text" name="location" id="location" class="form-control" value="{{ old('location', $session->location ?? '') }}">
    @error('location')<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <button class="btn btn-primary" type="submit">Save</button>
    <a href="{{ route('sessions.index') }}" class="btn btn-secondary">Cancel</a>
</div>
