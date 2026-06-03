<!DOCTYPE html>
<html lang="pt">

<head>

    <!-- META -->
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <title>{{ $title ?? 'SINEC - APP' }}</title>

    <!-- =======================================================
         BOOTSTRAP 5 CSS E CDN
    ======================================================== -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- =======================================================
         APP CSS (VITE)
    ======================================================== -->


    @vite(['resources/css/app.css', 'resources/css/theme.css', 'resources/js/app.js'])

    <!-- =======================================================
         THEME CSS
    ======================================================== -->

    <link rel="stylesheet" href="{{ asset('assets/css/theme.css') }}">

</head>

<body>

    <div class="app-layout">

        {{-- SIDEBAR --}}
        @include('layouts.partials.sidebar')

        {{-- NAVBAR --}}
        @include('layouts.partials.navbar')

        {{-- NAVBAR BOTTOM 
        @include('layouts.partials.navbar-bottom') --}}

        {{-- NAVBAR BOTTOM --}}
        @include('layouts.partials.navbar-bottom', [
            'titulo' => $titulo ?? 'Dashboard',
            'icone' => $icone ?? null,
            'subtitulo' => $subtitulo ?? null,
            'acoes' => $acoes ?? null,
            'trilha' => $trilha ?? null,
        ])

        <main class="main-content">

            <div class="page-wrapper">

                <section class="dashboard-content">

                    {{ $slot ?? '' }}

                    @yield('content')

                </section>

                <footer class="footer">

                </footer>

            </div>

        </main>

    </div>

    <!-- =======================================================
         BOOTSTRAP JS
    ======================================================== -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    {{-- PAGE SCRIPTS --}}
    @yield('scripts')

</body>

</html>
