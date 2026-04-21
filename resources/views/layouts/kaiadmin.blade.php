<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Mon App RH')</title>
    <!-- <link
        rel="icon"
        href="{{ asset('assets/img/logo-bmt.png') }}"
        type="image/x-icon" /> -->
        <link rel="icon" href="{{ asset('assets/img/logo-bmt.png') }}?v=2" type="image/png">
        <!-- <link rel="icon" href="{{ asset('assets/img/logo-bmt.png') }}" type="image/png" /> -->

    <!-- CSS KaiAdmin -->
    <link rel="stylesheet" href="{{ asset('assets/css/fonts.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/kaiadmin.min.css') }}" />

    @stack('styles')
</head>

<body>
    <div class="wrapper">

        {{-- SIDEBAR --}}
        @include('layouts.partials.sidebar')

        <div class="main-panel">

            {{-- NAVBAR --}}
            @include('layouts.partials.navbar')

            <div class="container">
                <div class="page-inner">

                    {{-- CONTENU DE CHAQUE PAGE --}}
                    @yield('content')

                </div>
            </div>

            {{-- FOOTER --}}
            @include('layouts.partials.footer')

        </div>
    </div>

    <!-- Scripts -->
    <script src="{{ asset('assets/js/core/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('assets/js/core/popper.min.js') }}"></script>
    <script src="{{ asset('assets/js/core/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js') }}"></script>
    <script src="{{ asset('assets/js/kaiadmin.min.js') }}"></script>

    @stack('scripts')
</body>

</html>