@csrf

<div class="mb-3">
    <label for="User_ID" class="form-label">User ID</label>
    <input type="number" name="User_ID" id="User_ID" class="form-control" value="{{ old('User_ID', $account->User_ID ?? '') }}">
    @error('User_ID')<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="User_Type" class="form-label">User Type</label>
    <input type="text" name="User_Type" id="User_Type" class="form-control" value="{{ old('User_Type', $account->User_Type ?? '') }}" required>
    @error('User_Type')<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="UserName" class="form-label">User Name</label>
    <input type="text" name="UserName" id="UserName" class="form-control" value="{{ old('UserName', $account->UserName ?? '') }}" required>
    @error('UserName')<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="password" class="form-label">Password @if(isset($account)) <small class="text-muted">(leave blank to keep current)</small>@endif</label>
    <input type="password" name="password" id="password" class="form-control" value="" {{ isset($account) ? '' : 'required' }}>
    @error('password')<div class="text-danger">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <button class="btn btn-primary" type="submit">Save</button>
    <a href="{{ route('accounts.index') }}" class="btn btn-secondary">Cancel</a>
</div>
