@section('skin_styles')
    @parent {{-- devemos incluir o conteúdo existente --}}
    <link rel="stylesheet" property="stylesheet"  href="{{ asset('/vendor/laravel-usp-theme/skins/fflch/css/style.css')}}">
    {{--
        Estilos modernos da skin FFLCH.
        Ficam inline para sobrescrever o style.css legado (que continua carregado por compatibilidade).
        Tudo está restrito a #skin_header, #skin_login_bar, #menu e .footer-fflch
        para não interferir no conteúdo das aplicações.
    --}}
    <style>
        :root {
            --fflch-blue: #062b6f;
            --fflch-blue-600: #0b3a8a;
            --fflch-blue-800: #041f52;
            --fflch-blue-50: #eef2fa;
            --fflch-ink: #1c2740;
            --fflch-muted: #5d6a85;
            --fflch-line: #e3e8f1;
            --fflch-accent: #fcb421;
            --fflch-font: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif;
        }

        /* ---------- Cabeçalho ---------- */
        #skin_header {
            font-family: var(--fflch-font);
            background: #fff;
        }
        #skin_header .fflch-logodefault {
            padding: 1.25rem 0 1rem;
        }
        #skin_header .fflch-firstsecondthird {
            display: flex;
            align-items: center;
            width: 100%;
            padding: 0;
        }
        #skin_header .fflch-first,
        #skin_header .fflch-second,
        #skin_header .fflch-third {
            width: auto;
            height: auto;
            min-width: 0;
        }
        #skin_header .fflch-first {
            flex: 0 0 auto;
        }
        #skin_header .fflch-logo-link {
            display: block;
            border-radius: .25rem;
        }
        #skin_header .fflch-logo-img {
            display: block;
            height: 52px;
            width: auto;
            max-width: none;
        }
        #skin_header .fflch-second {
            flex: 1 1 auto;
            margin-left: 1.25rem;
            padding: .15rem 0 .15rem 1.25rem;
            border-left: 1px solid var(--fflch-line);
        }
        #skin_header .fflch-second a {
            font-family: inherit;
            text-transform: none;
            text-decoration: none;
            color: inherit;
        }
        #skin_header .fflch-slogan {
            font-size: .72rem;
            line-height: 1.3;
            font-weight: 600;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: var(--fflch-muted);
            margin: 0 0 .2rem;
            padding: 0;
        }
        #skin_header .fflch-site-name {
            font-size: clamp(1.3rem, .95rem + 1.2vw, 1.9rem);
            line-height: 1.15;
            font-weight: 700;
            letter-spacing: -.015em;
            color: var(--fflch-blue);
            margin: 0;
            overflow-wrap: anywhere;
        }
        #skin_header .fflch-site-name-link:hover,
        #skin_header .fflch-slogan-link:hover {
            color: var(--fflch-blue-600);
        }
        #skin_header .fflch-third {
            flex: 0 0 auto;
            margin-left: 1.5rem;
        }
        #skin_header .fflch-logo-usp-link {
            display: block;
            opacity: .9;
            transition: opacity .15s ease;
        }
        #skin_header .fflch-logo-usp-link:hover {
            opacity: 1;
        }
        #skin_header .fflch-logo-usp-img {
            display: block;
            height: 34px;
            width: auto;
            max-width: none;
            padding: 0;
        }
        @media (max-width: 767.98px) {
            #skin_header .fflch-logodefault {
                padding: .85rem 0 .75rem;
            }
            #skin_header .fflch-logo-img {
                height: 38px;
            }
            #skin_header .fflch-second {
                margin-left: .85rem;
                padding-left: .85rem;
            }
            #skin_header .fflch-slogan {
                font-size: .62rem;
                letter-spacing: .05em;
            }
            #skin_header .fflch-site-name {
                font-size: 1.15rem;
                line-height: 1.2;
            }
            #skin_header .fflch-third {
                display: none;
            }
        }

        /* ---------- Barra de login ---------- */
        #skin_login_bar {
            font-family: var(--fflch-font);
            font-size: .875rem;
            color: var(--fflch-ink);
            padding-top: 0;
            margin-bottom: 0;
        }
        #skin_login_bar .fflch-login-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .75rem;
            min-height: 2.75rem;
            padding: .4rem 0;
            border-top: 1px solid var(--fflch-line);
        }
        #skin_login_bar .fflch-login-bar-start {
            min-width: 0;
        }
        #skin_login_bar .fflch-login-bar-end {
            display: flex;
            align-items: center;
            gap: .75rem;
            min-width: 0;
            margin-left: auto;
        }
        #skin_login_bar .fflch-user {
            display: flex;
            align-items: center;
            gap: .6rem;
            min-width: 0;
        }
        #skin_login_bar .fflch-user-avatar {
            flex: 0 0 auto;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2rem;
            height: 2rem;
            border-radius: 50%;
            background: var(--fflch-blue);
            color: #fff;
            font-size: .75rem;
            font-weight: 700;
            letter-spacing: .02em;
        }
        #skin_login_bar .fflch-user-info {
            display: flex;
            flex-direction: column;
            min-width: 0;
            line-height: 1.2;
        }
        #skin_login_bar .fflch-user-name {
            font-weight: 600;
            color: var(--fflch-ink);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        #skin_login_bar .fflch-user-email {
            font-size: .78rem;
            color: var(--fflch-muted);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        #skin_login_bar .fflch-guest {
            color: var(--fflch-muted);
            white-space: nowrap;
        }
        #skin_login_bar .fflch-guest svg,
        #skin_login_bar .fflch-guest i {
            color: #9aa5bb;
            margin-right: .3rem;
        }
        #skin_login_bar form {
            margin: 0;
        }
        #skin_login_bar .login_logout_link {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            padding: .32rem .9rem;
            border: 1px solid var(--fflch-blue);
            border-radius: 999px;
            color: var(--fflch-blue);
            background: #fff;
            font-weight: 600;
            font-size: .8125rem;
            line-height: 1.4;
            white-space: nowrap;
            cursor: pointer;
            transition: background-color .15s ease, color .15s ease, box-shadow .15s ease;
        }
        #skin_login_bar .login_logout_link svg {
            color: currentColor;
        }
        #skin_login_bar .login_logout_link:hover,
        #skin_login_bar .login_logout_link:focus {
            background: var(--fflch-blue);
            color: #fff;
            text-decoration: none;
        }
        #skin_login_bar .login_logout_link:hover svg,
        #skin_login_bar .login_logout_link:focus svg {
            color: #fff;
        }
        @media (max-width: 575.98px) {
            #skin_login_bar {
                padding-left: 15px;
                padding-right: 15px;
            }
            #skin_login_bar .fflch-user-email {
                display: none;
            }
        }

        /* ---------- Menu ---------- */
        #menu {
            font-family: var(--fflch-font);
            background: linear-gradient(180deg, var(--fflch-blue-600) 0%, var(--fflch-blue) 100%);
            box-shadow: 0 2px 10px rgba(4, 31, 82, .18);
            color: #fff;
            margin-bottom: 1.5rem;
        }
        #menu .fflch-navbar {
            min-height: 3rem;
            margin-bottom: 0 !important;
            background: transparent;
            border: 0;
        }
        #menu .fflch-navbar .navbar-nav {
            align-items: stretch;
        }
        @media (min-width: 576px) {
            /* muitos itens de menu quebram linha em vez de vazar a barra */
            #menu .fflch-navbar .navbar-collapse .navbar-nav.mr-auto {
                flex-wrap: wrap;
            }
        }
        #menu .fflch-navbar .nav-link,
        #menu .fflch-navbar .navbar-brand {
            position: relative;
            display: flex;
            align-items: center;
            gap: .45rem;
            height: 100%;
            padding: .85rem 1rem;
            color: rgba(255, 255, 255, .88);
            font-family: inherit;
            font-size: .8125rem;
            font-weight: 600;
            line-height: 1.3;
            letter-spacing: .03em;
            text-transform: uppercase;
            white-space: nowrap;
            border: 0;
            transition: background-color .15s ease, color .15s ease;
        }
        #menu .fflch-navbar .navbar-brand {
            margin-right: 0;
            font-size: 1rem;
        }
        #menu .fflch-navbar .nav-link:hover,
        #menu .fflch-navbar .nav-link:focus,
        #menu .fflch-navbar .navbar-brand:hover,
        #menu .fflch-navbar .navbar-brand:focus,
        #menu .fflch-navbar .show > .nav-link {
            color: #fff;
            background: rgba(255, 255, 255, .09);
            text-decoration: none;
        }
        #menu .fflch-navbar .nav-link.active {
            color: #fff;
            background: rgba(255, 255, 255, .12);
        }
        #menu .fflch-navbar .nav-link.active::before {
            content: "";
            position: absolute;
            left: .75rem;
            right: .75rem;
            bottom: 0;
            height: 3px;
            border-radius: 3px 3px 0 0;
            background: var(--fflch-accent);
        }
        #menu .fflch-navbar .nav-link:focus-visible,
        #menu .fflch-navbar .navbar-brand:focus-visible {
            outline: 2px solid var(--fflch-accent);
            outline-offset: -2px;
        }
        #menu .fflch-navbar .dropdown-toggle::after {
            transform: none;
            margin-left: .1rem;
            border-top-width: .28em;
            border-right-width: .28em;
            border-left-width: .28em;
            opacity: .8;
            transition: transform .15s ease;
        }
        #menu .fflch-navbar .dropdown-toggle[aria-expanded="true"]::after {
            transform: rotate(180deg);
        }

        /* dropdowns */
        #menu .fflch-navbar .dropdown,
        #menu .fflch-navbar .dropdown a {
            background: transparent;
        }
        #menu .fflch-navbar .dropdown-menu {
            min-width: 14rem;
            margin-top: 0;
            padding: .4rem;
            background: #fff;
            border: 1px solid rgba(4, 31, 82, .08);
            border-radius: .6rem;
            box-shadow: 0 12px 32px rgba(4, 31, 82, .18), 0 2px 6px rgba(4, 31, 82, .08);
            z-index: 1030;
        }
        #menu .fflch-navbar .dropdown-menu .dropdown-item {
            display: flex;
            align-items: center;
            gap: .55rem;
            padding: .5rem .8rem;
            border: 0;
            border-radius: .4rem;
            color: var(--fflch-ink);
            background: transparent;
            font-family: inherit;
            font-size: .875rem;
            font-weight: 500;
            line-height: 1.35;
            text-transform: none;
            letter-spacing: 0;
            white-space: normal;
        }
        #menu .fflch-navbar .dropdown-menu .dropdown-item svg,
        #menu .fflch-navbar .dropdown-menu .dropdown-item i {
            width: 1.1em;
            color: var(--fflch-muted);
        }
        #menu .fflch-navbar .dropdown-menu .dropdown-item:hover,
        #menu .fflch-navbar .dropdown-menu .dropdown-item:focus {
            background: var(--fflch-blue-50);
            color: var(--fflch-blue);
            text-decoration: none;
        }
        #menu .fflch-navbar .dropdown-menu .dropdown-item:hover svg,
        #menu .fflch-navbar .dropdown-menu .dropdown-item:hover i {
            color: var(--fflch-blue);
        }
        #menu .fflch-navbar .dropdown-menu .dropdown-item.active {
            background: var(--fflch-blue-50);
            color: var(--fflch-blue);
            font-weight: 600;
            box-shadow: inset 3px 0 0 var(--fflch-accent);
        }
        #menu .fflch-navbar .dropdown-menu .dropdown-header {
            padding: .55rem .8rem .3rem;
            color: var(--fflch-muted);
            font-size: .7rem;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
        }
        #menu .fflch-navbar .dropdown-menu .dropdown-divider {
            margin: .35rem .2rem;
            border-top-color: var(--fflch-line);
        }

        /* botão do menu em telas pequenas */
        #menu .fflch-navbar .navbar-toggler {
            display: none;
            align-items: center;
            gap: .5rem;
            margin: .5rem 0;
            padding: .3rem .7rem;
            color: #fff;
            font-size: .8125rem;
            font-weight: 600;
            letter-spacing: .04em;
            text-transform: uppercase;
            border: 1px solid rgba(255, 255, 255, .35);
            border-radius: .45rem;
        }
        #menu .fflch-navbar .navbar-toggler:hover,
        #menu .fflch-navbar .navbar-toggler:focus {
            background: rgba(255, 255, 255, .1);
        }
        #menu .fflch-navbar .navbar-toggler .navbar-toggler-icon {
            width: 1.2em;
            height: 1.2em;
            filter: none;
        }
        @media (max-width: 575.98px) {
            #menu .fflch-navbar {
                padding: 0 .25rem;
            }
            #menu .fflch-navbar .navbar-toggler {
                display: inline-flex;
            }
            #menu .fflch-navbar .navbar-collapse {
                padding-bottom: .6rem;
            }
            #menu .fflch-navbar .nav-link {
                padding: .7rem .75rem;
                border-radius: .4rem;
                font-size: .8125rem;
            }
            #menu .fflch-navbar .nav-link.active::before {
                left: 0;
                right: auto;
                top: .5rem;
                bottom: .5rem;
                width: 3px;
                height: auto;
                border-radius: 0 3px 3px 0;
            }
            #menu .fflch-navbar .navbar-nav .dropdown-menu {
                margin: 0 0 .35rem .75rem;
                background: rgba(255, 255, 255, .06);
                border: 0;
                border-left: 1px solid rgba(255, 255, 255, .2);
                border-radius: 0;
                box-shadow: none;
            }
            #menu .fflch-navbar .navbar-nav .dropdown-menu .dropdown-item {
                color: rgba(255, 255, 255, .85);
            }
            #menu .fflch-navbar .navbar-nav .dropdown-menu .dropdown-item svg,
            #menu .fflch-navbar .navbar-nav .dropdown-menu .dropdown-item i {
                color: rgba(255, 255, 255, .6);
            }
            #menu .fflch-navbar .navbar-nav .dropdown-menu .dropdown-item:hover,
            #menu .fflch-navbar .navbar-nav .dropdown-menu .dropdown-item:focus,
            #menu .fflch-navbar .navbar-nav .dropdown-menu .dropdown-item.active {
                background: rgba(255, 255, 255, .1);
                color: #fff;
            }
            #menu .fflch-navbar .navbar-nav .dropdown-menu .dropdown-header {
                color: rgba(255, 255, 255, .55);
            }
            #menu .fflch-navbar .navbar-nav .dropdown-menu .dropdown-divider {
                border-top-color: rgba(255, 255, 255, .15);
            }
        }

        /* ---------- Rodapé ---------- */
        .footer-fflch {
            font-family: var(--fflch-font);
            margin: 3rem -15px 0;
            padding: 1.75rem 15px;
            background: var(--fflch-blue-800);
            color: rgba(255, 255, 255, .75);
            font-size: .8125rem;
            border-top: 3px solid var(--fflch-accent);
        }
        .footer-fflch .fflch-footer-inner {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1rem 2rem;
        }
        .footer-fflch .fflch-footer-title {
            color: #fff;
            font-size: .9375rem;
            font-weight: 600;
            margin-bottom: .15rem;
        }
        .footer-fflch a {
            color: #fff;
            font-size: .8125rem;
            text-decoration: none;
            border-bottom: 1px solid rgba(255, 255, 255, .3);
            transition: border-color .15s ease;
        }
        .footer-fflch a:hover,
        .footer-fflch a:focus {
            color: #fff;
            text-decoration: none;
            border-bottom-color: var(--fflch-accent);
        }

        @media (prefers-reduced-motion: reduce) {
            #skin_header *, #skin_login_bar *, #menu *, .footer-fflch * {
                transition: none !important;
            }
        }

        @media print {
            #skin_login_bar, #menu {
                display: none !important;
            }
            #skin_header .fflch-logodefault {
                padding: 0 0 .5rem;
            }
            .footer-fflch {
                margin-top: 1rem;
                background: none;
                color: #000;
                border-top: 1px solid #000;
            }
            .footer-fflch .fflch-footer-title,
            .footer-fflch a {
                color: #000;
            }
        }
    </style>
@endsection

@section('skin_header')
    <header class="fflch-logodefault">

        <div class="fflch-firstsecondthird">

            <div class="fflch-first">
                <div class="fflch-item">
                    <a class="fflch-logo-link" href="{{ config('app.url')}}" title="Página inicial">
                        <img class="fflch-logo-img" src="{{ asset('/vendor/laravel-usp-theme/skins/fflch/images/logo_fflch.png') }}" alt="FFLCH - Faculdade de Filosofia, Letras e Ciências Humanas" width="163" height="52">
                    </a>
                </div>
            </div>

            <div class="fflch-second">
                <div class="fflch-item">
                    <div class="fflch-slogan">
                        <a class="fflch-slogan-link" href="{{ config('app.url')}}">{{ config('laravel-usp-theme.slogan','Faculdade de Filosofia, Letras e Ciências Humanas') }}</a>
                    </div>

                    <div class="fflch-site-name">
                        <a class="fflch-site-name-link" href="{{ config('app.url')}}">{{ config('app.name')}}</a>
                    </div>
                </div>
            </div>

            <div class="fflch-third">
                <div class="fflch-item">
                    <a class="fflch-logo-usp-link" href="https://www.usp.br" target="_blank" rel="noopener" title="Universidade de São Paulo">
                        <img class="fflch-logo-usp-img" src="{{ asset('/vendor/laravel-usp-theme/skins/fflch/images/usp.png') }}" alt="Logo da Universidade de São Paulo" width="84" height="34">
                    </a>
                </div>
            </div>

        </div>

    </header>
@endsection
