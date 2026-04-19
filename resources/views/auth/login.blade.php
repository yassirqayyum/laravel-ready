
@extends('layouts.auth')

@section('title', 'login')

@section('content')
<div class="fauth-card">
    <div class="fauth-card-head">
        <span class="fauth-kicker"><i class="bi bi-shield-check"></i> Secure Access</span>
        <h1 class="fauth-title">Welcome back</h1>
        <p class="fauth-subtitle">Sign in to continue to your KIU-HR web portal.</p>
    </div>

    {!! html()->form('POST', route('login'))->class('fauth-form needs-validation')->novalidate()->open() !!}
   @csrf
    @php
        $loginError = $errors->has('email') || $errors->has('password');
    @endphp

    <div class="fauth-field">

        {!! html()->label('Email address', 'email')->class('form-label') !!}

        {!! html()->email('email')
            ->value(old('email'))
            ->placeholder('youremail@example.com')
            ->class('form-control' . ($loginError ? ' is-invalid' : ''))
            ->id('email')
            ->required() !!}

    </div>


    <div class="fauth-field">

        <div class="fauth-row-between">
            {!! html()->label('Password', 'password')->class('form-label') !!}
            <a href="#" class="fauth-link">Forgot password?</a>
        </div>

        <div class="input-group">

            {!! html()->password('password')
                ->placeholder('Enter your password')
                ->class('form-control' . ($loginError? ' is-invalid' : ''))
                ->id('password')
                ->required() !!}

            <button class="btn btn-outline-secondary" type="button" data-toggle-password>
                <i class="bi bi-eye"></i>
            </button>

        </div>

    </div>

    <div class="fauth-row-between mb-3">

        <div class="form-check mb-0">

            {!! html()->checkbox('remember')
                ->id('remember')
                ->class('form-check-input') !!}

            {!! html()->label('Remember me', 'remember')->class('form-check-label') !!}

        </div>

        <a href="#" class="fauth-link">Use lock screen</a>
    </div>

    {!! html()->button('Sign In')
        ->type('submit')
        ->class('btn btn-primary w-100') !!}

    <div class="fauth-divider"><span>or continue with</span></div>

    <div class="fauth-social">
        <button type="button" class="btn btn-outline-secondary">
            <i class="bi bi-google"></i> Google
        </button>

        <button type="button" class="btn btn-outline-secondary">
            <i class="bi bi-github"></i> GitHub
        </button>
    </div>

    {!! html()->form()->close() !!}

    <p class="fauth-foot-text">Don't have an account? <a href="#" class="fauth-link">Create one</a></p>
</div>
@endsection

