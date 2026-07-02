@php
    // Get the logo path from config, or use a default if not set
    $logoPath = config('app.logo_path', 'images/logo.png');
@endphp

<img src="{{ asset('images/university logo.avif') }}" {{ $attributes }} alt="Logo" />
