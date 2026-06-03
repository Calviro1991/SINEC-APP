<nav class="navbar">

    {{-- =========================================================
         LEFT
    ========================================================== --}}
    <div class="navbar-left">

        {{-- MOBILE MENU --}}
        <button class="navbar-burger" id="navbarBurger">
            <i class="fa-solid fa-bars"></i>
        </button>

        {{-- BRAND --}}
        <a href="{{ url('/') }}" class="navbar-brand">

            <div class="navbar-logo">
                <i class="fa-solid fa-asterisk"></i>
            </div>

            <div class="navbar-brand-text">
                <strong>SINEC</strong>

                <small>
                    SISTEMA NACIONAL ESTÁGIO COMUNITARIO
                </small>
            </div>

        </a>

    </div>

    {{-- =========================================================
         RIGHT
    ========================================================== --}}
    <div class="navbar-right">

        {{-- FULLSCREEN --}}
        <button class="navbar-icon-btn" id="fullscreenBtn">
            <i class="fa-solid fa-expand"></i>
        </button>

        {{-- NOTIFICATIONS --}}
        <button class="navbar-icon-btn navbar-notification-btn">

            <i class="fa-solid fa-bell"></i>

            <span class="navbar-badge">
                {{ ($notifications ?? 0) > 9 ? '9+' : $notifications ?? 0 }}
            </span>

        </button>

        {{-- PROFILE --}}
        @php($user = auth()->user())

        <div class="profile-box">

            <button class="profile-trigger" id="profileTrigger">

                <div class="profile-avatar">

                    @if ($user?->avatar)
                        <img src="{{ asset($user->avatar) }}" alt="">
                    @else
                        {{ strtoupper(substr($user->name ?? 'EF', 0, 2)) }}
                    @endif

                </div>

                <div class="profile-info">
                    <span class="profile-name">
                        {{ $user->name ?? 'Elias FAS IDL' }}
                    </span>
                </div>

                <i class="fa-solid fa-chevron-down profile-arrow"></i>

            </button>

            {{-- DROPDOWN --}}
            <div class="profile-menu" id="profileMenu">

                <div class="profile-menu-header">

                    <strong>
                        {{ $user->name ?? 'Elias FAS IDL' }}
                    </strong>

                    <small>
                        {{ $user->role ?? 'super-admin' }}
                    </small>

                </div>

                <a href="#" class="profile-menu-item">
                    <i class="fa-solid fa-user"></i>
                    Meu Perfil
                </a>

                <a href="#" class="profile-menu-item">
                    <i class="fa-solid fa-gear"></i>
                    Definições
                </a>

                <a href="#" class="profile-menu-item">
                    <i class="fa-solid fa-circle-question"></i>
                    Ajuda
                </a>

                <div class="profile-divider"></div>

                <form action="" method="POST">
                    @csrf

                    <button type="submit" class="profile-menu-item danger">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        Terminar Sessão
                    </button>
                </form>

            </div>

        </div>

        {{-- SETTINGS --}}
        <button class="navbar-icon-btn">
            <i class="fa-solid fa-gear"></i>
        </button>

    </div>

</nav>

{{-- =========================================================
     SCRIPT
========================================================== --}}
<script>
    (() => {

        /*
        |--------------------------------------------------------------------------
        | MOBILE SIDEBAR
        |--------------------------------------------------------------------------
        */
        const burger = document.getElementById('navbarBurger');
        const sidebar = document.getElementById('sidebar');

        burger?.addEventListener('click', () => {
            sidebar?.classList.toggle('open');
        });

        /*
        |--------------------------------------------------------------------------
        | FULLSCREEN
        |--------------------------------------------------------------------------
        */
        const fullscreenBtn = document.getElementById('fullscreenBtn');

        fullscreenBtn?.addEventListener('click', () => {

            if (!document.fullscreenElement) {
                document.documentElement.requestFullscreen();
            } else {
                document.exitFullscreen();
            }

        });

        /*
        |--------------------------------------------------------------------------
        | PROFILE DROPDOWN
        |--------------------------------------------------------------------------
        */
        const profileBox = document.querySelector('.profile-box');
        const profileTrigger = document.getElementById('profileTrigger');

        profileTrigger?.addEventListener('click', (e) => {

            e.stopPropagation();

            profileBox.classList.toggle('open');

        });

        document.addEventListener('click', (e) => {

            if (!profileBox.contains(e.target)) {
                profileBox.classList.remove('open');
            }

        });

    })();
</script>
