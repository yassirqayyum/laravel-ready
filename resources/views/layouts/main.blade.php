<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Home') | HRM-KIU</title>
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

@include('partials.header')
@include('partials.sidebar')

<main class="main">

    @yield('content')

    @include('partials.footer')

</main>

<a href="#" class="back-to-top">
    <i class="bi bi-arrow-up"></i>
</a>

@yield('scripts')

</body>

</html>
