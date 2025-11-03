<?php $ln=$lang;?>
@extends('layouts.auth')
@section('page-title')
    {{ __('Register') }}
@endsection
@push('custom-scripts')
    @if (env('RECAPTCHA_MODULE') == 'on')
        {!! NoCaptcha::renderJs() !!}
    @endif
@endpush


@php
    $currantLang = basename(App::getLocale());
    $lang_name=\App\Models\Utility::get_lang_name($currantLang);
    
@endphp
@section('lang-selectbox')
    <li class="dropdown dash-h-item drp-language">
        <a class="dash-head-link dropdown-toggle btn " href="#" data-bs-toggle="dropdown" aria-expanded="false  ">
            <span class="drp-text">{{ Str::ucfirst($lang_name) }}
            </span>
        </a>
        <div class="dropdown-menu dash-h-dropdown dropdown-menu-end " data-bs-popper="static">
            @foreach (\App\Models\Utility::languages() as $code => $language)
                <a href="{{ url('register/' . $code) }}" tabindex="0" @if ($lang == $code) selected @endif
                    class="dropdown-item">
                    <span>{{ Str::ucfirst($language) }}</span>
                </a>
            @endforeach
        </div>
    </li>
@endsection


@section('content')
<div class="card-body">
        <div>
            <h2 class="mb-3 f-w-600">{{ __('Register') }}</h2>
        </div>
    {{ Form::open(['route' => 'store', 'method' => 'post', 'id' => 'loginForm']) }}
    
        @if (session('status'))
                <div class="mb-4 font-medium text-lg text-green-600 text-danger">
                    {{ __('Email SMTP settings does not configured so please contact to your site admin.') }}
                </div>
            @endif
            
        <div class="custom-login-form">
            <div class="form-group mb-3">
                <label class="form-label d-flex">{{ __('Full Name') }}</label>
                {{ Form::text('name', null, ['class' => 'form-control', 'placeholder' => __('Username')]) }}
            </div>
            @error('name')
                <span class="error invalid-name text-danger" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
            <div class="form-group mb-3">
                <label class="form-label d-flex">{{ __('Email') }}</label>
                {{ Form::text('email', null, ['class' => 'form-control', 'placeholder' => __('Email address')]) }}
            </div>
            @error('email')
                <span class="error invalid-email text-danger" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
            <div class="form-group mb-3">
                <label class="form-label d-flex">{{ __('Password') }}</label>
                {{ Form::password('password', ['class' => 'form-control', 'id' => 'input-password', 'placeholder' => __('Password')]) }}
            </div>
            @error('password')
                <span class="error invalid-password text-danger" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
            <div class="form-group">
                <label class="form-control-label d-flex">{{ __('Confirm password') }}</label>
                {{ Form::password('password_confirmation', ['class' => 'form-control', 'id' => 'confirm-input-password', 'placeholder' => __('Confirm Password')]) }}

                @error('password_confirmation')
                    <span class="error invalid-password_confirmation text-danger" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            @if(env('RECAPTCHA_MODULE') == 'on')
                <div class="form-group col-lg-12 col-md-12 mt-3">
                    {!! NoCaptcha::display() !!}
                    @error('g-recaptcha-response')
                    <span class="small text-danger" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                </div>
                @endif
                
            <div class="d-grid">
                <button class="btn btn-primary btn-block mt-2">{{ __('Register') }}</button>
            </div>

        </div>
        <p class="mb-2 my-4 text-center">{{ __('Already have an account?') }} <a href="{{ url('login/'."$ln") }}"
                class="my-4 text-primary">{{ __('Login') }}</a></p>
    </div>
           
@endsection
