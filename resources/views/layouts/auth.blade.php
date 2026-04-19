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
    @stack('scripts')
</head>

<body data-new-gr-c-s-check-loaded="14.1282.0" data-gr-ext-installed="">
<div class="fauth">
    <main class="fauth-main">
        <div class="fauth-main-inner">


            @include('partials.auth.header')

            @yield('content')


            @include('partials.auth.footer')


        </div>
    </main>
</div>

@yield('scripts')

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const toggleBtn = document.querySelector('[data-toggle-password]');
        const passwordInput = document.getElementById('password');

        if (toggleBtn && passwordInput) {

            toggleBtn.addEventListener('click', function () {

                const type = passwordInput.getAttribute('type') === 'password'
                             ? 'text'
                             : 'password';

                passwordInput.setAttribute('type', type);

                const icon = this.querySelector('i');

                if (type === 'text') {
                    icon.classList.remove('bi-eye');
                    icon.classList.add('bi-eye-slash');
                } else {
                    icon.classList.remove('bi-eye-slash');
                    icon.classList.add('bi-eye');
                }
            });

        }

    });
</script>

</body>

</html>
