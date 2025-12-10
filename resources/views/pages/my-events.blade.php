@extends('layouts.app')

@section('title', 'Meus Eventos')

@push('styles')
    {{-- CSS específico para a página de academia/cursos do template --}}
    <link rel="stylesheet" href="{{ asset('materialize/assets/vendor/css/pages/app-academy.css') }}" />
@endpush

@section('content')

    <h4 class="py-3 mb-4">Meus Eventos</h4>

    <div class="row g-4" id="events-list-container">
        <!-- O JavaScript irá preencher esta área com os cartões dos eventos -->
        <div class="col-12 text-center">
            <p>A carregar os seus eventos...</p>
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        document.addEventListener('racketHubReady', function () {
            if (!window.RacketHub || !window.RacketHub.token) return;

            const token = window.RacketHub.token;
            const container = document.getElementById('events-list-container');

            const fetchMyEvents = async () => {
                try {
                    const response = await fetch('/api/events', {
                        headers: {
                            'Authorization': `Bearer ${token}`,
                            'Accept': 'application/json'
                        }
                    });
                    if (!response.ok) throw new Error('Falha ao carregar os eventos.');

                    const events = await response.json();
                    renderEvents(events);

                } catch (error) {
                    console.error(error);
                    container.innerHTML = `<div class="col-12"><div class="alert alert-danger">${error.message}</div></div>`;
                }
            };

            const renderEvents = (events) => {
                container.innerHTML = ''; // Limpa a mensagem de "a carregar"

                if (events.length === 0) {
                    container.innerHTML = `
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body text-center">
                                <p>Você ainda não criou nenhum evento.</p>
                                <a href="{{ route('events.create') }}" class="btn btn-primary">Criar o meu primeiro evento</a>
                            </div>
                        </div>
                    </div>
                `;
                    return;
                }

                events.forEach(event => {
                    const manageUrl = `/events/${event.id}/manage`;
                    const eventCard = document.createElement('div');
                    eventCard.className = 'col-sm-6 col-lg-4';

                    // Mapeamento para nomes de desportos e tipos de jogo mais amigáveis
                    const sportNames = {
                        tennis: 'Tênis',
                        table_tennis: 'Tênis de Mesa',
                        padel: 'Padel',
                        pickleball: 'Pickleball',
                        beach_tennis: 'Beach Tênis',
                        racquetball: 'Raquetinha'
                    };
                    const gameTypes = {
                        singles: 'Simples',
                        doubles: 'Dupla',
                        mixed: 'Misto',
                        teams: 'Times'
                    };

                    const sportName = sportNames[event.sport] || event.sport || 'Desporto';
                    const gameTypeName = gameTypes[event.type] || event.type;
                    const categoryCount = event.categories.length;

                    eventCard.innerHTML = `
                    <div class="card p-2 h-100 shadow-none border rounded-3">
                        <div class="rounded-2 text-center mb-3">
                            <a href="${manageUrl}">
                                <img class="img-fluid" src="{{ asset('materialize/assets/img/pages/tennis.png') }}" alt="Imagem do Evento" />
                            </a>
                        </div>
                        <div class="card-body p-3 pt-1">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="badge rounded-pill bg-label-primary">${sportName}</span>
                                <span class="badge rounded-pill bg-label-success">Em Andamento</span>
                            </div>
                            <a href="${manageUrl}" class="h5">${event.name}</a>
                            <p class="mt-2">${event.description || 'Sem descrição.'}</p>

                            <div class="d-flex flex-wrap mt-4">
                                <div class="me-3">
                                    <p class="text-nowrap"><i class="ti ti-users ti-sm me-2"></i>${gameTypeName}</p>
                                </div>
                                <div class="me-3">
                                    <p class="text-nowrap"><i class="ti ti-layout-grid ti-sm me-2"></i>${categoryCount} Categorias</p>
                                </div>
                            </div>

                            <hr class="my-3" />
                            <div class="d-flex flex-column flex-md-row gap-4 text-nowrap">
                                <a class="w-100 btn btn-outline-primary d-flex align-items-center" href="${manageUrl}">
                                    <span class="me-1">Gerir Evento</span><i class="ti ti-arrow-right lh-1 scaleX-n1-rtl"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                `;
                    container.appendChild(eventCard);
                });
            };

            fetchMyEvents();
        });
    </script>
@endpush
