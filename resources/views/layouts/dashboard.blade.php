@php
if (request()->is('admin/*') || request()->is('admin')) {
    $bodyClass = 'admin-layout';
}elseif (request()->is('dashboard/*') || request()->is('dashboard')) {
    $bodyClass = 'dashboard-layout';
}
else {
    $bodyClass = 'main-layout';
}
@endphp
<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="utf-8" />
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/images/fav.png') }}" />
    <title>@yield('title', 'ADMIN CARGO | BEG Aero')</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom css -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head> 
<body class="{{ $bodyClass }}">
    @include('partials.dynamic-header')

    @yield('content')
  
    @include('partials.dashboard.footer')

    @include('components.dashboard.loader')

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assets/js/custom.js') }}"></script>
    @stack('scripts')
</body>
</html>