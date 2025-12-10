@extends('layouts.app')

@section('title', 'Evento - Informações')

{{-- ========================================================================= --}}
{{-- ESTILOS CSS ESPECÍFICOS PARA ESTA PÁGINA --}}
{{-- ========================================================================= --}}
@push('styles')
    {{-- CSS para o layout do banner --}}
    <link rel="stylesheet" href="{{ asset('materialize/assets/vendor/css/pages/page-profile.css') }}"/>
@endpush


{{-- ========================================================================= --}}
{{-- CONTEÚDO PRINCIPAL DA PÁGINA --}}
{{-- ========================================================================= --}}
@section('content')

    <div class="row">
        <div class="col-12">
            <div class="card mb-6">
                <div class="user-profile-header-banner">
                    <img src="{{ asset('materialize/assets/img/illustrations/event.png') }}" alt="Banner image"
                         class="rounded-top"/>
                </div>
                <div class="user-profile-header d-flex flex-column flex-sm-row text-sm-start text-center mb-5">
                    <div class="flex-shrink-0 mt-n2 mx-sm-0 mx-auto">
                        <img
                            src="{{ asset('materialize/assets/img/avatars/logo-rp.png') }}"
                            alt="user image"
                            class="d-block h-auto ms-0 ms-sm-5 rounded-4 user-profile-img"/>
                    </div>
                    <div class="flex-grow-1 mt-4 mt-sm-12">
                        <div
                            class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start mx-5 flex-md-row flex-column gap-6">
                            <div class="user-profile-info">
                                <h4 class="mb-2" id="event-name">A carregar...</h4>
                                <ul
                                    class="list-inline mb-0 d-flex align-items-center flex-wrap justify-content-sm-start justify-content-center gap-4">
                                    <li class="list-inline-item">
                                        <i class="ti ti-ball-tennis me-2"></i><span
                                            class="fw-medium" id="event-sport">...</span>
                                    </li>
                                    <li class="list-inline-item">
                                        <i class="ti ti-calendar-event me-2"></i><span
                                            class="fw-medium" id="event-dates">...</span>
                                    </li>
                                </ul>
                            </div>
                            <div id="header-buttons">
                                <a href="javascript:void(0)" class="btn btn-success" id="subscribe-button">
                                    <i class="ti ti-user-plus me-2"></i>Inscrever-se
                                </a>
                                <a href="#" class="btn btn-primary d-none" id="edit-event-button">
                                    <i class="ti ti-pencil me-2"></i>Editar Evento
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="nav-align-top">
                <ul class="nav nav-pills flex-column flex-sm-row mb-6 row-gap-2" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a class="nav-link active" data-bs-toggle="tab" data-bs-target="#info-tab" href="javascript:void(0);" role="tab" aria-selected="true">
                            <i class="ti ti-info-circle me-2"></i>Info & Jogos
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" data-bs-toggle="tab" data-bs-target="#sponsors-tab" href="javascript:void(0);" role="tab" aria-selected="false">
                            <i class="ti ti-building-community me-2"></i>Patrocinadores
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" data-bs-toggle="tab" data-bs-target="#categories-tab" href="javascript:void(0);" role="tab" aria-selected="false">
                            <i class="ti ti-layout-grid me-2"></i>Categorias
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <div class="tab-content p-0">
        <!-- Aba de Info & Jogos -->
        <div class="tab-pane fade show active" id="info-tab" role="tabpanel">
            <div class="row">
                <div class="col-xl-4 col-lg-5 col-md-5">
                    <div class="card mb-6">
                        <div class="card-body">
                            <small class="card-text text-uppercase text-body-secondary small">Sobre</small>
                            <ul class="list-unstyled my-3 py-1">
                                <li class="d-flex align-items-center mb-4">
                                    <i class="ti ti-user-circle"></i><span class="fw-medium mx-2">Organizador:</span>
                                    <span id="event-creator">...</span>
                                </li>
                                <li class="d-flex align-items-center mb-4">
                                    <i class="ti ti-check"></i><span
                                        class="fw-medium mx-2">Status:</span> <span>Inscrições Abertas</span>
                                </li>
                            </ul>
                            <small class="card-text text-uppercase text-body-secondary small">Descrição</small>
                            <p class="mt-3" id="event-description">...</p>
                        </div>
                    </div>
                </div>

                <div class="col-xl-8 col-lg-7 col-md-7">
                    <div class="card">
                        <h5 class="card-header">Jogos Recentes</h5>
                        <div class="table-responsive">
                            <table class="table table-border-bottom-0">
                                <thead>
                                <tr>
                                    <th>Categoria</th>
                                    <th>Rodada</th>
                                    <th>Jogadores</th>
                                    <th>Resultado</th>
                                </tr>
                                </thead>
                                <tbody id="matches-table-body">
                                {{-- Os jogos serão inseridos aqui pelo JavaScript --}}
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Aba de Patrocinadores -->
        <div class="tab-pane fade" id="sponsors-tab" role="tabpanel">
            <div class="card">
                <h5 class="card-header">Patrocinadores do Evento</h5>
                <div class="card-body">
                    <div class="row" id="sponsors-container">
                        {{-- Os patrocinadores serão inseridos aqui --}}
                    </div>
                </div>
            </div>
        </div>
        <!-- Aba de Categorias -->
        <div class="tab-pane fade" id="categories-tab" role="tabpanel">
            <div class="row g-4" id="categories-container">
                {{-- As categorias e os seus inscritos serão inseridos aqui --}}
            </div>
        </div>
    </div>
@endsection


{{-- ========================================================================= --}}
{{-- SCRIPTS JS ESPECÍFICOS PARA ESTA PÁGINA --}}
{{-- ========================================================================= --}}
@push('scripts')
    <script>
        document.addEventListener('racketHubReady', function () {
            if (!window.RacketHub || !window.RacketHub.token) return;

            const token = window.RacketHub.token;
            const user = window.RacketHub.user;
            const eventId = {{ $eventId }};

            const sportNames = {
                tennis: 'Tênis', table_tennis: 'Tênis de Mesa', padel: 'Padel',
                pickleball: 'Pickleball', beach_tennis: 'Beach Tênis', racquetball: 'Raquetinha'
            };

            const fetchEventData = async () => {
                try {
                    const response = await fetch(`/api/events/${eventId}`, {
                        headers: { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json' }
                    });
                    if (!response.ok) throw new Error('Falha ao carregar o evento.');
                    const event = await response.json();

                    // Preenche os dados principais
                    document.getElementById('event-name').textContent = event.name;
                    document.getElementById('event-sport').textContent = sportNames[event.sport] || event.sport;
                    document.getElementById('event-dates').textContent = event.start_date ? `De ${new Date(event.start_date).toLocaleDateString()}` : 'Data a definir';
                    document.getElementById('event-creator').textContent = event.creator ? event.creator.name : 'Desconhecido';
                    document.getElementById('event-description').textContent = event.description || 'Sem descrição.';

                    // Mostra/Esconde botões com base no dono do evento
                    const subscribeButton = document.getElementById('subscribe-button');
                    const editButton = document.getElementById('edit-event-button');
                    if (user.id === event.creator_id) {
                        if(subscribeButton) subscribeButton.style.display = 'none';
                        if(editButton) {
                            editButton.classList.remove('d-none');
                            editButton.href = `/events/${event.id}/edit`;
                        }
                    }

                    // Renderiza as novas abas
                    renderSponsors(event.sponsors);
                    renderCategories(event.categories);

                    // Busca e renderiza os jogos
                    fetchAndRenderMatches(event.categories);

                } catch (error) {
                    console.error(error);
                    document.getElementById('event-name').textContent = "Erro ao carregar evento";
                }
            };

            const renderSponsors = (sponsors) => {
                const container = document.getElementById('sponsors-container');
                if (!container) return;
                if (!sponsors || sponsors.length === 0) {
                    container.innerHTML = '<p>Este evento ainda não tem patrocinadores.</p>';
                    return;
                }
                container.innerHTML = sponsors.map(sponsor => `
                <div class="col-md-4 col-sm-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <img src="${sponsor.logo_url || '{{ asset('materialize/assets/img/avatars/1.png') }}'}" alt="${sponsor.name}" class="mb-3 rounded" height="80">
                            <h5 class="card-title">${sponsor.name}</h5>
                            <a href="${sponsor.website_url || '#'}" target="_blank" class="btn btn-sm btn-label-primary">Visitar Site</a>
                        </div>
                    </div>
                </div>
            `).join('');
            };

            const renderCategories = (categories) => {
                const container = document.getElementById('categories-container');
                if (!container) return;
                if (!categories || categories.length === 0) {
                    container.innerHTML = '<p>Este evento ainda não tem categorias definidas.</p>';
                    return;
                }
                container.innerHTML = categories.map(category => `
                <div class="col-md-6">
                    <div class="card">
                        <h5 class="card-header d-flex justify-content-between align-items-center">
                            ${category.name}
                            <span class="badge bg-label-primary">${category.registrations.length} / ${category.max_participants || '∞'}</span>
                        </h5>
                        <div class="table-responsive">
                            <table class="table table-flush">
                                <thead class="thead-light"><tr><th>Participante</th><th>Status</th></tr></thead>
                                <tbody>
                                    ${category.registrations.length > 0 ? category.registrations.map(reg => `
                                        <tr>
                                            <td>${reg.registrable ? reg.registrable.name : 'N/A'}</td>
                                            <td><span class="badge bg-label-success">${reg.status}</span></td>
                                        </tr>
                                    `).join('') : '<tr><td colspan="2" class="text-center">Nenhum inscrito.</td></tr>'}
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            `).join('');
            };

            const fetchAndRenderMatches = async (categories) => {
                const matchesTableBody = document.getElementById('matches-table-body');
                if (!matchesTableBody) return;
                matchesTableBody.innerHTML = '<tr><td colspan="4" class="text-center">A carregar jogos...</td></tr>';
                let allMatchesHtml = '';

                if (!categories || categories.length === 0) {
                    matchesTableBody.innerHTML = '<tr><td colspan="4" class="text-center">Nenhuma categoria para mostrar jogos.</td></tr>';
                    return;
                }

                for (const category of categories) {
                    const matchesResponse = await fetch(`/api/categories/${category.id}/matches`, {
                        headers: { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json' }
                    });
                    if (matchesResponse.ok) {
                        const matches = await matchesResponse.json();
                        matches.forEach(match => {
                            const player1Name = match.player1 ? match.player1.name : 'A definir';
                            const player2Name = match.player2 ? match.player2.name : 'A definir';
                            const score = match.score ? `${match.score.player1} - ${match.score.player2}` : 'Pendente';
                            allMatchesHtml += `
                            <tr>
                                <td>${category.name}</td>
                                <td><span class="badge rounded-pill bg-label-info me-1">${match.stage || 'N/A'}</span></td>
                                <td>${player1Name} vs. ${player2Name}</td>
                                <td><span class="badge rounded-pill bg-label-success me-1">${score}</span></td>
                            </tr>
                        `;
                        });
                    }
                }
                matchesTableBody.innerHTML = allMatchesHtml || '<tr><td colspan="4" class="text-center">Nenhum jogo encontrado.</td></tr>';
            };

            fetchEventData();
        });
    </script>
@endpush
