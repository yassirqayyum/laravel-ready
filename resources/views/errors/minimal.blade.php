@extends('layouts.error')

@section('content')

    @php
        $code = (int) trim($__env->yieldContent('code', '500'));
        $message = trim($__env->yieldContent('message', 'Something went wrong. Please try again.'));

        $dashboard = auth('web')->check()
            ? route('backend.dashboard')
            : (auth('applicant')->check()
                ? route('applicant.dashboard')
                : url('/'));

        $previous = url()->previous() != url()->current()
            ? url()->previous()
            : url('/');
    @endphp

    <div class="na-error-shell">


        <header class="na-error-head">
            <a href="{{ url('/') }}" class="na-error-logo">
                <img src="{{ asset('storage/assets/images/logo.webp') }}" alt="HRM-KIU">
                <span>HRM-KIU</span>
            </a>

            <span class="na-error-status">
            Error {{ $code }}
        </span>
        </header>


        <div class="na-error-layout">

            <div class="na-error-main">

            <span class="na-error-icon danger">
                <i class="bi bi-exclamation-octagon"></i>
            </span>

                <h2 class="na-error-title">
                    @switch($code)
                        @case(401)
                            Authentication Required
                            @break

                        @case(402)
                            Payment Required
                            @break

                        @case(403)
                            Access Denied
                            @break

                        @case(404)
                            Page Not Found
                            @break

                        @case(419)
                            Session Expired
                            @break

                        @case(429)
                            Too Many Requests
                            @break

                        @case(500)
                            Internal Server Error
                            @break

                        @case(503)
                            Service Unavailable
                            @break

                        @default
                            Unexpected Error
                    @endswitch
                </h2>

                <p class="na-error-text">
                    {{ $message }}
                </p>

                <div class="na-error-meta">
                    <span><i class="bi bi-activity"></i> System Status: Monitoring</span>
                    <span><i class="bi bi-clock"></i> Incident logged</span>
                </div>

                <div class="na-error-actions">

                    <a href="{{ $previous }}" class="btn btn-primary">
                        <i class="bi bi-arrow-clockwise me-1"></i> Try Again
                    </a>

                    <a href="{{ $dashboard }}" class="btn btn-outline-secondary">
                        <i class="bi bi-house me-1"></i> Dashboard
                    </a>

                </div>

            </div>

            <aside class="na-error-side">

                <h6>What happened?</h6>

                @switch($code)

                    @case(401)
                        <div class="na-error-step active">You are not logged in.</div>
                        <div class="na-error-step">Please sign in to continue.</div>
                        @break

                    @case(403)
                        <div class="na-error-step active">You don't have permission.</div>
                        <div class="na-error-step">Contact administrator if needed.</div>
                        @break

                    @case(404)
                        <div class="na-error-step active">Page does not exist.</div>
                        <div class="na-error-step">It may have been moved or deleted.</div>
                        @break

                    @case(419)
                        <div class="na-error-step active">Your session expired.</div>
                        <div class="na-error-step">Refresh and try again.</div>
                        @break

                    @case(429)
                        <div class="na-error-step active">Too many requests sent.</div>
                        <div class="na-error-step">Please wait and retry later.</div>
                        @break

                    @case(500)
                        <div class="na-error-step active">Server encountered an error.</div>
                        <div class="na-error-step">We are fixing it.</div>
                        @break

                    @case(503)
                        <div class="na-error-step active">Service temporarily unavailable.</div>
                        <div class="na-error-step">System maintenance in progress.</div>
                        @break

                    @default
                        <div class="na-error-step active">Unexpected issue occurred.</div>
                        <div class="na-error-step">Please try again later.</div>

                @endswitch

                <div class="na-error-step">
                    If problem continues, contact support.
                </div>

            </aside>

        </div>

    </div>

@endsection
