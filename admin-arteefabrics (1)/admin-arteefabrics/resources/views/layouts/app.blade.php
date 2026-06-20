<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel')</title>

    <script>
        window.Laravel = {!! json_encode(['csrfToken' => csrf_token()]) !!};
    </script>

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    @stack('styles')

    @php
        $headerCode = App\Models\Setting::get('header_code', '');
    @endphp

    @if(!empty($headerCode))
        <!--begin::Custom Header Code Injection-->
        {!! $headerCode !!}
        <!--end::Custom Header Code Injection-->
    @endif
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    @include('header')
    <main class="app-main">
        @yield('content')
    </main>
    @include('footer')

    @stack('scripts')

    @php
        $footerCode = App\Models\Setting::get('footer_code', '');
    @endphp

    @if(!empty($footerCode))
        <!--begin::Custom Footer Code Injection-->
        {!! $footerCode !!}
        <!--end::Custom Footer Code Injection-->
    @endif
</body>

</html>