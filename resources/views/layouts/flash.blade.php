@if(session('success'))<div class="card">{{ session('success') }}</div>@endif
@if(session('error'))<div class="card">{{ session('error') }}</div>@endif
@if($errors->any())
    <div class="card">
        @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
    </div>
@endif