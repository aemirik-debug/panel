@if (session('success'))
    <p class="rounded-lg bg-light-secondary-container p-gutter-md text-light-on-secondary-container" role="status">{{ session('success') }}</p>
@endif
@if ($errors->any())
    <ul class="rounded-lg bg-light-error-container p-gutter-md text-light-on-error-container" role="alert">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif
