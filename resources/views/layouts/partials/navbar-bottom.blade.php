<nav class="navbar-bottom">

    <div class="navbar-bottom-header">

        <div class="navbar-bottom-info">

            @isset($icone)
                <div class="navbar-bottom-icon">
                    <i class="fa-solid {{ $icone }}"></i>
                </div>
            @endisset

            <div>
                <h1 class="navbar-bottom-title">
                    {{ $titulo ?? 'Dashboard' }}
                </h1>

                @isset($subtitulo)
                    <p class="navbar-bottom-subtitle">
                        {{ $subtitulo }}
                    </p>
                @endisset
            </div>

        </div>

        @isset($acoes)
            <div class="navbar-bottom-actions">
                {!! $acoes !!}
            </div>
        @endisset

    </div>

    @isset($trilha)
        <div class="navbar-bottom-breadcrumb">
            <ol class="breadcrumb">
                @foreach ($trilha as $rotulo => $url)
                    @if (!$loop->last && $url)
                        <li class="breadcrumb-item">
                            <a href="{{ $url }}">{{ $rotulo }}</a>
                        </li>
                    @else
                        <li class="breadcrumb-item active">
                            {{ $rotulo }}
                        </li>
                    @endif
                @endforeach
            </ol>
        </div>
    @endisset

</nav>
