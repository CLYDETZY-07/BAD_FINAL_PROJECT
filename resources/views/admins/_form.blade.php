@csrf

<div class="mb-3">
    <label for="UserName" class="form-label">User Name</label>
    <input type="text" name="UserName" id="UserName" class="form-control" value="{{ old('UserName', $admin->UserName ?? '') }}" required>
    @error('UserName')<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="Password" class="form-label">Password @if(isset($admin)) <small class="text-muted">(leave blank to keep current)</small>@endif</label>
    <input type="password" name="Password" id="Password" class="form-control" value="" {{ isset($admin) ? '' : 'required' }}>
    @error('Password')<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <button class="btn btn-primary" type="submit">Save</button>
    <a href="{{ route('admins.index') }}" class="btn btn-secondary">Cancel</a>
</div>
