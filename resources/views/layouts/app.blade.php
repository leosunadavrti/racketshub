<!doctype html>
<html
    lang="pt-BR"
    class="layout-navbar-fixed layout-menu-fixed layout-compact"
    dir="ltr"
    data-skin="default"
    data-bs-theme="light"
    data-assets-path="{{ asset('materialize/assets/') }}/"
    data-template="horizontal-menu-template">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <meta name="robots" content="noindex, nofollow" />
    <title>Racket Hub - @yield('title', 'Home')</title>

    <link rel="icon" type="image/x-icon" href="{{ asset('materialize/assets/img/favicon/favicon.ico') }}" />

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&ampdisplay=swap" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('materialize/assets/vendor/fonts/iconify-icons.css') }}" />

    {{-- CORE CSS (Essencial para TODAS as páginas) --}}
    <link rel="stylesheet" href="{{ asset('materialize/assets/vendor/css/core.css') }}" />
    <link rel="stylesheet" href="{{ asset('materialize/assets/vendor/css/theme-default.css') }}" />
    <link rel="stylesheet" href="{{ asset('materialize/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />
    <link rel="stylesheet" href="{{ asset('materialize/assets/vendor/libs/node-waves/node-waves.css') }}" />
    <link rel="stylesheet" href="{{ asset('materialize/assets/vendor/libs/typeahead-js/typeahead.css') }}" />
    <link rel="stylesheet" href="{{ asset('materialize/assets/css/demo.css') }}" />

    {{-- Helpers --}}
    <script src="{{ asset('materialize/assets/vendor/js/helpers.js') }}"></script>
    <script src="{{ asset('materialize/assets/js/config.js') }}"></script>

    {{-- STYLES: Área para CSS específico da página filha --}}
    @stack('styles')
</head>

<body>
<div class="layout-wrapper layout-navbar-full layout-horizontal layout-without-menu">
    <div class="layout-container">

        {{-- Inclui a Navbar Superior --}}
        @include('partials.navbar')

        <div class="layout-page">
            <div class="content-wrapper">

                {{-- Inclui o Menu Horizontal --}}
                @include('partials.horizontal-menu')

                <div class="container-xxl flex-grow-1 container-p-y">
                    {{-- CONTEÚDO DA PÁGINA VEM AQUI --}}
                    @yield('content')
                </div>

                {{-- Inclui o Footer --}}
                @include('partials.footer')

                <div class="content-backdrop fade"></div>
            </div>
        </div>
    </div>
</div>

<div class="layout-overlay layout-menu-toggle"></div>
<div class="drag-target"></div>

{{-- CORE JS (Essencial para TODAS as páginas) --}}
<script src="{{ asset('materialize/assets/vendor/libs/jquery/jquery.js') }}"></script>
<script src="{{ asset('materialize/assets/vendor/libs/popper/popper.js') }}"></script>
<script src="{{ asset('materialize/assets/vendor/js/bootstrap.js') }}"></script>
<script src="{{ asset('materialize/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
<script src="{{ asset('materialize/assets/vendor/libs/node-waves/node-waves.js') }}"></script>
<script src="{{ asset('materialize/assets/vendor/libs/typeahead-js/typeahead.js') }}"></script>
<script src="{{ asset('materialize/assets/vendor/js/menu.js') }}"></script>
<script src="{{ asset('materialize/assets/js/main.js') }}"></script>
<script src="{{ asset('materialize/assets/vendor/js/template-customizer.js') }}"></script>

{{-- Script de Autenticação --}}
<script>
    document.addEventListener('DOMContentLoaded', async function() {
        const token = localStorage.getItem('auth_token');
        if (!token && !['/login', '/register'].includes(window.location.pathname)) {
            window.location.href = '/login';
            return;
        }
        if (token) {
            try {
                const response = await fetch('/api/user', {
                    method: 'GET',
                    headers: { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json' }
                });
                if (response.status === 401) {
                    localStorage.removeItem('auth_token');
                    window.location.href = '/login';
                    return;
                }
                const user = await response.json();
                const userNameElement = document.getElementById('user-name');
                if(userNameElement) userNameElement.textContent = user.name;
                window.RacketHub = { user: user, token: token };

                // **A CORREÇÃO:** Emite um evento a avisar que os dados do utilizador estão prontos
                document.dispatchEvent(new CustomEvent('racketHubReady'));

            } catch (error) {
                console.error('Erro:', error);
                localStorage.removeItem('auth_token');
                window.location.href = '/login';
            }
            const logoutButton = document.getElementById('logout-button');
            if(logoutButton) {
                logoutButton.addEventListener('click', async function(event) {
                    event.preventDefault();
                    try {
                        await fetch('/api/logout', {
                            method: 'POST',
                            headers: { 'Authorization': `Bearer ${token}` }
                        });
                    } finally {
                        localStorage.removeItem('auth_token');
                        window.location.href = '/login';
                    }
                });
            }
        }

        const submitButtons = document.querySelectorAll('.btn-submit-loading');
        submitButtons.forEach(button => {
            button.addEventListener('click', function() {
                if (this.form && !this.form.checkValidity()) {
                    return;
                }
                this.disabled = true;
                this.innerHTML = `
                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                    A processar...
                `;
            });
        });
    });
</script>

{{-- SCRIPTS: Área para JS específico da página filha --}}
@stack('scripts')
</body>
</html>
