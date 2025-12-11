@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Account Details</h1>
    <div class="card">
        <div class="card-body">
            <p><strong>User Type</strong>: {{ $account->User_Type }}</p>
            <p><strong>UserName</strong>: {{ $account->UserName }}</p>
            <a href="{{ route('accounts.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>
</div>
@endsection
