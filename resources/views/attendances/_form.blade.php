@csrf

<div class="mb-3">
    <label for="Participant_ID" class="form-label">Participant</label>
    <select name="Participant_ID" id="Participant_ID" class="form-select" required>
        <option value="">-- select --</option>
        @foreach($participants as $p)
            <option value="{{ $p->Participant_ID }}" {{ (int)old('Participant_ID', $attendance->Participant_ID ?? 0) === $p->Participant_ID ? 'selected' : '' }}>{{ $p->name }}</option>
        @endforeach
    </select>
    @error('Participant_ID')<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="Session_ID" class="form-label">Session</label>
    <select name="Session_ID" id="Session_ID" class="form-select" required>
        <option value="">-- select --</option>
        @foreach($sessions as $s)
            <option value="{{ $s->Session_ID }}" {{ (int)old('Session_ID', $attendance->Session_ID ?? 0) === $s->Session_ID ? 'selected' : '' }}>{{ $s->title }} ({{ $s->date }})</option>
        @endforeach
    </select>
    @error('Session_ID')<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="status" class="form-label">Status</label>
    <input type="text" name="status" id="status" class="form-control" value="{{ old('status', $attendance->status ?? '') }}">
    @error('status')<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <button class="btn btn-primary" type="submit">Save</button>
    <a href="{{ route('attendances.index') }}" class="btn btn-secondary">Cancel</a>
</div>
