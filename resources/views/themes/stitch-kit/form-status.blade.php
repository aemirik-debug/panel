@if (session('sector_success'))<p role="status" class="kit-form-status">{{ session('sector_success') }}</p>@endif
@if ($errors->any())
    <ul role="alert" class="kit-form-status">
        @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
    </ul>
@endif
