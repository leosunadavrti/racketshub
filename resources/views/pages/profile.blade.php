@extends('layouts.app')

@section('title', 'O Meu Perfil')

@section('page-css')
    {{-- CSS específico para a página de perfil, se o seu template tiver um --}}
    <link rel="stylesheet" href="{{ asset('template/vendor/css/pages/page-profile.css') }}" />
@endsection

@section('content')
    <h4 class="py-3 mb-4">
        <span class="text-muted fw-light">Utilizador /</span> Perfil
    </h4>

    <!-- Header -->
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="user-profile-header-banner">
                    <img src="{{ asset('template/img/pages/profile-banner.png') }}" alt="Banner image" class="rounded-top">
                </div>
                <div class="user-profile-header d-flex flex-column flex-sm-row text-sm-start text-center mb-4">
                    <div class="flex-shrink-0 mt-n2 mx-sm-0 mx-auto">
                        <img src="{{ asset('template/img/avatars/1.png') }}" alt="user image" class="d-block h-auto ms-0 ms-sm-4 rounded user-profile-img">
                    </div>
                    <div class="flex-grow-1 mt-3 mt-sm-5">
                        <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start mx-4 flex-md-row flex-column gap-4">
                            <div class="user-profile-info">
                                <h4 id="profile-user-name">Carregando...</h4>
                                <ul class="list-inline mb-0 d-flex align-items-center flex-wrap justify-content-sm-start justify-content-center gap-2">
                                    <li class="list-inline-item"><i class="ti ti-color-swatch"></i> Jogador de Ténis</li>
                                    <li class="list-inline-item"><i class="ti ti-map-pin"></i> Portugal</li>
                                    <li class="list-inline-item"><i class="ti ti-calendar"></i> Juntou-se em Abril 2024</li>
                                </ul>
                            </div>
                            <a href="javascript:void(0)" class="btn btn-primary">
                                <i class="ti ti-user-check me-1"></i>Conectado
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--/ Header -->

    <!-- Navbar pills -->
    <div class="row">
        <div class="col-md-12">
            <ul class="nav nav-pills flex-column flex-sm-row mb-4">
                <li class="nav-item"><a class="nav-link active" href="javascript:void(0);"><i class="ti-user-circle me-1 ti-xs"></i> Perfil</a></li>
                <li class="nav-item"><a class="nav-link" href="javascript:void(0);"><i class="ti-users me-1 ti-xs"></i> Equipas</a></li>
                <li class="nav-item"><a class="nav-link" href="javascript:void(0);"><i class="ti-layout-grid me-1 ti-xs"></i> Projetos</a></li>
                <li class="nav-item"><a class="nav-link" href="javascript:void(0);"><i class="ti-link me-1 ti-xs"></i> Conexões</a></li>
            </ul>
        </div>
    </div>
    <!--/ Navbar pills -->

    <!-- User Profile Content -->
    <div class="row">
        <div class="col-xl-4 col-lg-5 col-md-5">
            <!-- About User -->
            <div class="card mb-4">
                <div class="card-body">
                    <small class="card-text text-uppercase">Sobre</small>
                    <ul class="list-unstyled mb-4 mt-3">
                        <li class="d-flex align-items-center mb-3"><i class="ti ti-user"></i><span class="fw-medium mx-2">Nome Completo:</span> <span id="about-fullname">...</span></li>
                        <li class="d-flex align-items-center mb-3"><i class="ti ti-check"></i><span class="fw-medium mx-2">Status:</span> <span>Ativo</span></li>
                        <li class="d-flex align-items-center mb-3"><i class="ti ti-crown"></i><span class="fw-medium mx-2">Role:</span> <span>Jogador</span></li>
                    </ul>
                    <small class="card-text text-uppercase">Detalhes</small>
                    <ul class="list-unstyled mb-4 mt-3">
                        <li class="d-flex align-items-center mb-3"><i class="ti ti-file-description"></i><span class="fw-medium mx-2">Biografia:</span> <span id="about-bio">...</span></li>
                        <li class="d-flex align-items-center mb-3"><i class="ti ti-ruler-2"></i><span class="fw-medium mx-2">Altura:</span> <span id="about-altura">...</span></li>
                        <li class="d-flex align-items-center mb-3"><i class="ti ti-barbell"></i><span class="fw-medium mx-2">Peso:</span> <span id="about-peso">...</span></li>
                        <li class="d-flex align-items-center mb-3"><i class="ti ti-hand-grab"></i><span class="fw-medium mx-2">Mão Dominante:</span> <span id="about-mao">...</span></li>
                    </ul>
                </div>
            </div>
            <!--/ About User -->
        </div>
        <div class="col-xl-8 col-lg-7 col-md-7">
            <!-- Activity Timeline -->
            <div class="card card-action mb-4">
                <div class="card-header align-items-center">
                    <h5 class="card-action-title mb-0">Linha do Tempo de Atividades</h5>
                </div>
                <div class="card-body pb-0">
                    <ul class="timeline ms-1 mb-0">
                        <li class="timeline-item timeline-item-transparent">
                            <span class="timeline-point timeline-point-primary"></span>
                            <div class="timeline-event">
                                <div class="timeline-header">
                                    <h6 class="mb-0">Jogo de Duplas vs João & Maria</h6>
                                    <small class="text-muted">Hoje</small>
                                </div>
                                <p class="mb-2">Vitória por 6-4, 6-3.</p>
                            </div>
                        </li>
                        <li class="timeline-item timeline-item-transparent">
                            <span class="timeline-point timeline-point-info"></span>
                            <div class="timeline-event">
                                <div class="timeline-header">
                                    <h6 class="mb-0">Inscrição no Torneio de Verão</h6>
                                    <small class="text-muted">Ontem</small>
                                </div>
                                <p class="mb-0">Inscrito na categoria Singulares Masculino A.</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
            <!--/ Activity Timeline -->
        </div>
    </div>
    <!--/ User Profile Content -->
@endsection

@section('page-script')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Espera que o script de autenticação do layout principal termine
            setTimeout(() => {
                if (!window.RacketHub || !window.RacketHub.token) {
                    return; // Sai se não estiver autenticado
                }

                const token = window.RacketHub.token;
                const user = window.RacketHub.user;

                // Preenche o nome do utilizador no cabeçalho
                document.getElementById('profile-user-name').textContent = user.name;
                document.getElementById('about-fullname').textContent = user.name;

                // Função para carregar os dados do perfil
                const loadProfileData = async () => {
                    try {
                        const response = await fetch('/api/profile', {
                            headers: {
                                'Authorization': `Bearer ${token}`,
                                'Accept': 'application/json'
                            }
                        });
                        if (!response.ok) throw new Error('Falha ao carregar o perfil.');

                        const profile = await response.json();

                        // Preenche o cartão "Sobre"
                        document.getElementById('about-bio').textContent = profile.bio || 'N/A';
                        if (profile.attributes) {
                            document.getElementById('about-altura').textContent = profile.attributes.altura || 'N/A';
                            document.getElementById('about-peso').textContent = profile.attributes.peso || 'N/A';
                            document.getElementById('about-mao').textContent = profile.attributes.mao_dominante || 'N/A';
                        }

                    } catch (error) {
                        console.error(error);
                    }
                };

                // Carrega os dados
                loadProfileData();

            }, 150);
        });
    </script>
@endsection
