@if(session('success'))
    <div class="container">
        <div class="alert alert-success">{{ session('success') }}</div>
    </div>
@endif

@if(session('error'))
    <div class="container">
        <div class="alert alert-danger">{{ session('error') }}</div>
    </div>
@endif

@if($errors->any())
    <div class="container">
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif
