@csrf

<div class="mb-3">
    <label for="Generated_Date" class="form-label">Generated Date</label>
    <input type="date" name="Generated_Date" id="Generated_Date" class="form-control" value="{{ old('Generated_Date', isset($report) ? $report->Generated_Date : '') }}" required>
    @error('Generated_Date')<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="Coordinator_ID" class="form-label">Coordinator</label>
    <select name="Coordinator_ID" id="Coordinator_ID" class="form-select" required>
        <option value="">-- select --</option>
        @foreach($coordinators as $coord)
            <option value="{{ $coord->Coordinator_ID }}" {{ (int)old('Coordinator_ID', $report->Coordinator_ID ?? 0) === $coord->Coordinator_ID ? 'selected' : '' }}>{{ $coord->name }}</option>
        @endforeach
    </select>
    @error('Coordinator_ID')<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <button class="btn btn-primary" type="submit">Save</button>
    <a href="{{ route('reports.index') }}" class="btn btn-secondary">Cancel</a>
</div>
