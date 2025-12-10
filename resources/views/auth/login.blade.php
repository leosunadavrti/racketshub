<!DOCTYPE html>

<html lang="pt-br" class="light-style layout-wide customizer-hide" dir="ltr" data-theme="theme-default" data-assets-path="{{ asset('materialize/assets/') }}/" data-template="vertical-menu-template">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title>Login - Racket Hub</title>

    <link rel="icon" type="image/x-icon" href="{{ asset('materialize/assets/img/favicon/favicon.ico') }}" />

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet" />

    {{-- Icons --}}
    <link rel="stylesheet" href="{{ asset('materialize/assets/vendor/fonts/tabler-icons.css') }}" />
    <link rel="stylesheet" href="{{ asset('materialize/assets/vendor/fonts/boxicons.css') }}" />


    {{-- Core CSS --}}
    <link rel="stylesheet" href="{{ asset('materialize/assets/vendor/css/core.css') }}" />
    <link rel="stylesheet" href="{{ asset('materialize/assets/vendor/css/theme-default.css') }}" />
    <link rel="stylesheet" href="{{ asset('materialize/assets/css/demo.css') }}" />

    {{-- Page --}}
    <link rel="stylesheet" href="{{ asset('materialize/assets/vendor/css/pages/page-auth.css') }}" />

    {{-- Helpers --}}
    <script src="{{ asset('materialize/assets/vendor/js/helpers.js') }}"></script>
    <script src="{{ asset('materialize/assets/js/config.js') }}"></script>
</head>

<body>
<!-- Content -->
<div class="container-xxl">
    <div class="authentication-wrapper authentication-basic container-p-y">
        <div class="authentication-inner py-4">
            <!-- Login -->
            <div class="card">
                <div class="card-body">
                    <!-- Logo -->
                    <div class="app-brand justify-content-center mb-4 mt-2">
                        <a href="#" class="app-brand-link gap-2">
                            <span class="app-brand-text demo text-body fw-bold ms-1">Racket Hub</span>
                        </a>
                    </div>
                    <!-- /Logo -->
                    <h4 class="mb-1 pt-2">Bem-vindo ao Racket Hub! 👋</h4>
                    <p class="mb-4">Por favor, entre na sua conta para começar</p>

                    <form id="login-form" class="mb-3">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="Digite seu email" autofocus required />
                        </div>
                        <div class="mb-3 form-password-toggle">
                            <div class="d-flex justify-content-between">
                                <label class="form-label" for="password">Senha</label>
                                <a href="#">
                                    <small>Esqueceu a senha?</small>
                                </a>
                            </div>
                            <div class="input-group input-group-merge">
                                <input type="password" id="password" class="form-control" name="password" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" aria-describedby="password" required />
                                <span class="input-group-text cursor-pointer"><i class="ti ti-eye-off"></i></span>
                            </div>
                        </div>
                        <div id="error-message" class="alert alert-danger" style="display: none; margin-bottom: 10px;"></div>
                        <div class="mb-3">
                            <button class="btn btn-primary d-grid w-100" type="submit">Entrar</button>
                        </div>
                    </form>

                    <p class="text-center">
                        <span>Novo na nossa plataforma?</span>
                        <a href="#">
                            <span>Crie uma conta</span>
                        </a>
                    </p>

                    <div class="divider my-4">
                        <div class="divider-text">ou</div>
                    </div>

                    <div class="d-flex justify-content-center">
                        <a href="{{ url('/api/auth/google/redirect') }}" class="btn btn-icon btn-label-google-plus me-3">
                            <i class="tf-icons bx bxl-google"></i>
                        </a>
                    </div>
                </div>
            </div>
            <!-- /Register -->
        </div>
    </div>
</div>

<!-- / Content -->

{{-- Core JS --}}
<script src="{{ asset('materialize/assets/vendor/libs/jquery/jquery.js') }}"></script>
<script src="{{ asset('materialize/assets/vendor/libs/popper/popper.js') }}"></script>
<script src="{{ asset('materialize/assets/vendor/js/bootstrap.js') }}"></script>

{{-- Main JS --}}
<script src="{{ asset('materialize/assets/js/main.js') }}"></script>

<!-- Page JS -->
<script>
    document.getElementById('login-form').addEventListener('submit', async function(event) {
        event.preventDefault();

        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;
        const errorMessageDiv = document.getElementById('error-message');

        errorMessageDiv.style.display = 'none';

        try {
            const response = await fetch('/api/login', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    email: email,
                    password: password
                })
            });

            const data = await response.json();

            if (!response.ok) {
                errorMessageDiv.textContent = data.message || 'Ocorreu um erro.';
                if(data.errors && data.errors.email) {
                    errorMessageDiv.textContent = data.errors.email[0];
                }
                errorMessageDiv.style.display = 'block';
                return;
            }

            localStorage.setItem('auth_token', data.access_token);

            window.location.href = '/dashboard';

        } catch (error) {
            console.error('Erro ao fazer login:', error);
            errorMessageDiv.textContent = 'Não foi possível conectar ao servidor.';
            errorMessageDiv.style.display = 'block';
        }
    });
</script>
</body>
</html>
