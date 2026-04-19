<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('code', 'Error') - @yield('title', 'Application')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <meta name="description" content="Human Resource Management System KIU">
    <meta name="keywords" content="hrm kiu, hr kiu, hr office kiu">

    <link rel="icon" href="{{ asset('storage/assets/images/logo.webp') }}">
    <link rel="apple-touch-icon" href="{{ asset('storage/assets/images/logo.webp') }}">

    @vite(['resources/css/general.css', 'resources/js/general.js'])
    @yield('styles')

</head>

<body>


<div class="na-error-page na-error-500">
    @yield('content')
</div>

@yield('scripts')

</body>

</html>
