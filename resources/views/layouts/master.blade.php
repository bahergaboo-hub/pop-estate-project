<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'Prop Estate'))</title>
    <meta name="description" content="@yield('meta_description', 'Prop Estate helps buyers search listings, compare properties, and calculate mortgages.')">
    @stack('meta')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
    @stack('styles')
</head>
<body>
<div class="app-shell d-flex flex-column">
    <nav class="navbar navbar-expand-lg navbar-dark site-navbar sticky-top">
        <div class="container py-2">
            <a class="navbar-brand fw-semibold" href="{{ route('home') }}">
                {{ config('app.name', 'Prop Estate') }}
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('properties.list') }}">Properties</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('comparison.list') }}">Compare</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('mortgage.list') }}">Mortgage</a>
                    </li>
                    @can('manage leads')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('leads.list') }}">Leads</a>
                        </li>
                    @endcan
                    @role('admin')
                        <li class="nav-item">
                            <a class="nav-link" href="/admin">Admin Panel</a>
                        </li>
                    @endrole
                </ul>
                <div class="d-flex align-items-center gap-2">
                    @auth
                        <span class="navbar-text small text-white-50">
                            Signed in as {{ auth()->user()->name }}
                        </span>
                        <form method="POST" action="{{ route('auth.logout') }}" class="mb-0">
                            {{ csrf_field() }}
                            <button class="btn btn-outline-light btn-sm" type="submit">Logout</button>
                        </form>
                    @endauth
                    @guest
                        <a href="{{ route('auth.login') }}" class="btn btn-outline-light btn-sm">Login</a>
                        <a href="{{ route('auth.register') }}" class="btn btn-gold btn-sm">Register</a>
                    @endguest
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1 py-4 py-lg-5">
        <div class="container">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
@yield('scripts')
</body>
</html>
