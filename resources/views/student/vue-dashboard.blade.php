<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard - {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
    <div id="app"></div>
    
    <script>
        window.Laravel = {
            csrfToken: '{{ csrf_token() }}',
            user: @json(auth()->user()->load('role')),
            apiUrl: '{{ config('app.url') }}/api',
            isAuthenticated: true
        };
    </script>
    
    @if(file_exists(public_path('frontend/dist/assets/index.js')))
        <script type="module" src="{{ asset('frontend/dist/assets/index.js') }}"></script>
    @else
        <script type="module" src="http://localhost:5173/src/main.js"></script>
    @endif
</body>
</html>