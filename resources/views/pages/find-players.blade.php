@extends('layouts.app')

@section('title', 'Procurar Jogadores')

@push('styles')
    {{-- CSS específico para a biblioteca Select2 --}}
    <link rel="stylesheet" href="{{ asset('materialize/assets/vendor/libs/select2/select2.css') }}" />
@endpush

@section('content')
    <h4 class="py-3 mb-4">
        <span class="text-muted fw-light">Jogadores /</span> Procurar
    </h4>

    <div class="card mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="search-input" class="form-label">Nome do Jogador</label>
                    <input type="text" id="search-input" class="form-control" placeholder="Procurar por nome...">
                </div>
                <div class="col-md-3">
                    <label for="sport-filter" class="form-label">Desporto</label>
                    <select id="sport-filter" class="select2 form-select">
                        <option value="">Todos</option>
                        {{-- Os desportos serão carregados aqui no futuro --}}
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="level-filter" class="form-label">Nível</label>
                    <select id="level-filter" class="select2 form-select">
                        <option value="">Todos</option>
                        <option>Iniciante</option>
                        <option>Intermédio</option>
                        <option>Avançado</option>
                    </select>
                </div>
                <div class="col-md-12">
                    <label for="distance-filter" class="form-label">Distância: <span id="distance-value">25</span> km</label>
                    <input type="range" class="form-range" min="5" max="100" step="5" value="25" id="distance-filter">
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-12 text-end">
                    <button id="search-button" class="btn btn-primary">Procurar</button>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4" id="players-list-container">
        {{-- Os resultados da busca serão inseridos aqui --}}
        <div class="col-12 text-center">
            <p>Use os filtros acima para encontrar jogadores.</p>
        </div>
    </div>
@endsection

@push('scripts')
    {{-- JS específico para a biblioteca Select2 --}}
    <script src="{{ asset('materialize/assets/vendor/libs/select2/select2.js') }}"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            // **INÍCIO DA CORREÇÃO**

            const distanceSlider = document.getElementById('distance-filter');
            const distanceValue = document.getElementById('distance-value');

            // Garante que os elementos existem antes de adicionar o listener
            if (distanceSlider && distanceValue) {
                // Adiciona o 'event listener' para o evento 'input'
                distanceSlider.addEventListener('input', () => {
                    // Atualiza o texto do span com o valor atual do slider
                    distanceValue.textContent = distanceSlider.value;
                });
            }

            // Inicializa os dropdowns com Select2
            // Este código usa jQuery ($), que é carregado no layout principal
            $('.select2').each(function () {
                var $this = $(this);
                $this.wrap('<div class="position-relative"></div>');
                $this.select2({
                    placeholder: 'Selecione um valor',
                    dropdownParent: $this.parent()
                });
            });

            // **FIM DA CORREÇÃO**

            // O resto da lógica da página depende da autenticação, por isso
            // esperamos que o script principal do layout termine.
            setTimeout(() => {
                if (!window.RacketHub || !window.RacketHub.token) return;

                const token = window.RacketHub.token;
                const searchButton = document.getElementById('search-button');
                const container = document.getElementById('players-list-container');

                const searchPlayers = async () => {
                    container.innerHTML = `<div class="col-12 text-center"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>`;

                    // Coleta todos os filtros
                    const query = document.getElementById('search-input').value;
                    const sportId = document.getElementById('sport-filter').value;
                    const skillLevel = document.getElementById('level-filter').value;
                    const distance = distanceSlider.value;

                    let searchUrl = `/api/players/search?distance=${distance}`;
                    if (query) searchUrl += `&q=${query}`;
                    if (sportId) searchUrl += `&sport_id=${sportId}`;
                    if (skillLevel) searchUrl += `&skill_level=${skillLevel}`;

                    try {
                        const response = await fetch(searchUrl, {
                            headers: {
                                'Authorization': `Bearer ${token}`,
                                'Accept': 'application/json'
                            }
                        });
                        if (!response.ok) throw new Error('Falha ao procurar jogadores.');

                        const players = await response.json();
                        renderPlayers(players);

                    } catch (error) {
                        console.error(error);
                        container.innerHTML = `<div class="col-12"><div class="alert alert-danger">${error.message}</div></div>`;
                    }
                };

                const renderPlayers = (players) => {
                    container.innerHTML = '';
                    if (players.length === 0) {
                        container.innerHTML = `<div class="col-12 text-center"><p>Nenhum jogador encontrado com estes critérios.</p></div>`;
                        return;
                    }
                    players.forEach(player => {
                        const playerCard = document.createElement('div');
                        playerCard.className = 'col-xl-4 col-lg-6 col-md-6';
                        playerCard.innerHTML = `
                        <div class="card">
                            <div class="card-body text-center">
                                <div class="mx-auto mb-3">
                                    <img src="{{ asset('materialize/assets/img/avatars/1.png') }}" alt="Avatar" class="rounded-circle w-px-100">
                                </div>
                                <h5 class="mb-1 card-title">${player.name}</h5>
                                <span>${player.profile && player.profile.bio ? player.profile.bio.substring(0, 30)+'...' : 'Novo jogador'}</span>
                                <div class="d-flex align-items-center justify-content-center my-3">
                                    {{-- Adicionar stats como nível aqui no futuro --}}
                        </div>
                        <div class="d-flex align-items-center justify-content-center">
                            <a href="#" class="btn btn-primary d-flex align-items-center me-3"><i class="ti-user-plus me-1 ti-sm"></i>Convidar</a>
                            <a href="#" class="btn btn-label-secondary btn-icon"><i class="ti ti-mail ti-sm"></i></a>
                         </div>
                    </div>
                </div>
`;
                        container.appendChild(playerCard);
                    });
                };

                searchButton.addEventListener('click', searchPlayers);

            }, 150);
        });
    </script>
@endpush
