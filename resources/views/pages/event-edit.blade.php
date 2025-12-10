@extends('layouts.app')

@section('title', 'Editar Evento')

@push('styles')
    <link rel="stylesheet" href="{{ asset('materialize/assets/vendor/libs/select2/select2.css') }}" />
@endpush

@section('content')
    <h4 class="py-3 mb-4">
        <span class="text-muted fw-light">Eventos /</span> Editar Evento
    </h4>

    <div class="row">
        <div class="col-md-12">
            <div class="card mb-4">
                <h5 class="card-header">Editar Detalhes do Evento</h5>
                <div class="card-body">
                    <form id="form-edit-event" onsubmit="return false">
                        <div id="alert-container"></div>
                        <div class="text-center" id="form-loading-spinner">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                        <div id="form-fields-container" class="d-none">
                            {{-- O HTML do formulário será inserido aqui --}}
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('materialize/assets/vendor/libs/select2/select2.js') }}"></script>
    <script>
        document.addEventListener('racketHubReady', function () {
            if (!window.RacketHub || !window.RacketHub.token) return;

            const token = window.RacketHub.token;
            const eventId = {{ $eventId }};
            const form = document.getElementById('form-edit-event');
            const formFieldsContainer = document.getElementById('form-fields-container');
            const formSpinner = document.getElementById('form-loading-spinner');

            const sportOptions = { tennis: 'Tênis', table_tennis: 'Tênis de Mesa', padel: 'Padel', pickleball: 'Pickleball', beach_tennis: 'Beach Tênis', racquetball: 'Raquetinha' };
            const typeOptions = { singles: 'Simples', doubles: 'Dupla', mixed: 'Misto', teams: 'Times' };

            const fetchAndRenderForm = async () => {
                try {
                    const response = await fetch(`/api/events/${eventId}`, { headers: { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json' } });
                    if (!response.ok) throw new Error('Falha ao carregar dados do evento.');
                    const event = await response.json();

                    // Constrói o HTML do formulário
                    formFieldsContainer.innerHTML = `
                    <div class="row g-3">
                        <div class="col-sm-6"><label for="name" class="form-label">Nome do Evento</label><input class="form-control" type="text" id="name" name="name" value="${event.name}" /></div>
                        <div class="col-sm-6"><label for="type" class="form-label">Tipo de Jogo</label><select class="select2 form-select" id="type" name="type">${Object.entries(typeOptions).map(([k, v]) => `<option value="${k}" ${event.type === k ? 'selected' : ''}>${v}</option>`).join('')}</select></div>
                        <div class="col-sm-6"><label for="sport" class="form-label">Desporto</label><select class="select2 form-select" id="sport" name="sport">${Object.entries(sportOptions).map(([k, v]) => `<option value="${k}" ${event.sport === k ? 'selected' : ''}>${v}</option>`).join('')}</select></div>
                        <div class="col-sm-6"><label for="start_date" class="form-label">Data de Início</label><input class="form-control" type="datetime-local" id="start_date" name="start_date" value="${event.start_date ? new Date(event.start_date).toISOString().slice(0,16) : ''}" /></div>
                        <div class="col-12"><label for="description" class="form-label">Descrição</label><textarea class="form-control" id="description" name="description" rows="3">${event.description || ''}</textarea></div>
                    </div>
                    <hr class="my-4" />
                    <h5 class="mb-3">Patrocinadores</h5>
                    <div id="sponsor-repeater-container"></div>
                    <div class="row"><div class="col-12"><button type="button" class="btn btn-primary" id="add-sponsor-btn"><i class="ti ti-plus me-1"></i>Adicionar Patrocinador</button></div></div>
                    <hr class="my-4" />
                    <h5 class="mb-3">Categorias</h5>
                    <div id="category-repeater-container"></div>
                    <div class="row"><div class="col-12"><button type="button" class="btn btn-primary" id="add-category-btn"><i class="ti ti-plus me-1"></i>Adicionar Categoria</button></div></div>
                    <div class="mt-4"><button type="submit" class="btn btn-primary me-2 btn-submit-loading">Guardar Alterações</button><a href="{{ route('events.my') }}" class="btn btn-label-secondary">Cancelar</a></div>
                `;

                    // Popula as categorias e patrocinadores
                    event.sponsors.forEach(addSponsorRow);
                    event.categories.forEach(addCategoryRow);

                    initializePluginsAndListeners();

                    formSpinner.classList.add('d-none');
                    formFieldsContainer.classList.remove('d-none');

                } catch (error) {
                    form.innerHTML = `<div class="alert alert-danger">${error.message}</div>`;
                }
            };

            const addSponsorRow = (sponsor = {}) => {
                const sponsorContainer = document.getElementById('sponsor-repeater-container');
                const newRow = document.createElement('div');
                newRow.classList.add('row', 'g-3', 'mb-3', 'border', 'p-3', 'rounded', 'align-items-center');
                newRow.innerHTML = `
                <input type="hidden" data-field="id" value="${sponsor.id || ''}">
                <div class="col-sm-4"><label class="form-label">Nome do Patrocinador</label><input type="text" data-field="name" class="form-control" value="${sponsor.name || ''}" required /></div>
                <div class="col-sm-3"><label class="form-label">Website</label><input type="url" data-field="website_url" class="form-control" value="${sponsor.website_url || ''}" /></div>
                <div class="col-sm-3"><label class="form-label">Telefone</label><input type="text" data-field="phone" class="form-control" value="${sponsor.phone || ''}" /></div>
                <div class="col-sm-2 d-flex align-items-end"><button type="button" class="btn btn-danger btn-icon btn-remove-sponsor"><i class="ti ti-trash"></i></button></div>
            `;
                sponsorContainer.appendChild(newRow);
                newRow.querySelector('.btn-remove-sponsor').addEventListener('click', function() { this.closest('.row').remove(); });
            };

            const addCategoryRow = (category = {}) => {
                const categoryContainer = document.getElementById('category-repeater-container');
                const newRow = document.createElement('div');
                newRow.classList.add('row', 'g-3', 'mb-3', 'border', 'p-3', 'rounded', 'align-items-center');
                newRow.innerHTML = `
                <input type="hidden" data-field="id" value="${category.id || ''}">
                <div class="col-sm-4"><label class="form-label">Nome</label><input type="text" data-field="name" class="form-control" value="${category.name || ''}" required /></div>
                <div class="col-sm-3"><label class="form-label">Formato</label><select data-field="format" class="form-select" required><option value="grupos_e_playoff" ${category.format === 'grupos_e_playoff' ? 'selected' : ''}>Grupos & Playoff</option><option value="simples" ${category.format === 'simples' ? 'selected' : ''}>Eliminatória Simples</option></select></div>
                <div class="col-sm-2"><label class="form-label">Max.</label><input type="number" data-field="max_participants" class="form-control" value="${category.max_participants || ''}" /></div>
                <div class="col-sm-2"><label class="form-label">Valor (R$)</label><input type="number" step="0.01" data-field="fee" class="form-control" value="${category.fee || ''}" /></div>
                <div class="col-sm-1 d-flex align-items-end"><button type="button" class="btn btn-danger btn-icon btn-remove-category"><i class="ti ti-trash"></i></button></div>
            `;
                categoryContainer.appendChild(newRow);
                newRow.querySelector('.btn-remove-category').addEventListener('click', function() { this.closest('.row').remove(); });
            };

            const initializePluginsAndListeners = () => {
                $('.select2').each(function () {
                    var $this = $(this);
                    $this.wrap('<div class="position-relative"></div>');
                    $this.select2({ placeholder: 'Selecione', dropdownParent: $this.parent() });
                });
                document.getElementById('add-category-btn').addEventListener('click', () => addCategoryRow());
                document.getElementById('add-sponsor-btn').addEventListener('click', () => addSponsorRow());
                form.addEventListener('submit', handleFormSubmit);
            };

            const handleFormSubmit = async (e) => {
                e.preventDefault();
                const eventData = {
                    name: document.getElementById('name').value,
                    type: document.getElementById('type').value,
                    description: document.getElementById('description').value,
                    sport: document.getElementById('sport').value,
                    start_date: document.getElementById('start_date').value,
                    sponsors: [],
                    categories: []
                };
                document.querySelectorAll('#sponsor-repeater-container .row').forEach(row => {
                    eventData.sponsors.push({
                        id: row.querySelector('[data-field="id"]').value || null,
                        name: row.querySelector('[data-field="name"]').value,
                        website_url: row.querySelector('[data-field="website_url"]').value,
                        phone: row.querySelector('[data-field="phone"]').value,
                    });
                });
                document.querySelectorAll('#category-repeater-container .row').forEach(row => {
                    eventData.categories.push({
                        id: row.querySelector('[data-field="id"]').value || null,
                        name: row.querySelector('[data-field="name"]').value,
                        format: row.querySelector('[data-field="format"]').value,
                        max_participants: row.querySelector('[data-field="max_participants"]').value || null,
                        fee: row.querySelector('[data-field="fee"]').value || null,
                    });
                });

                try {
                    const response = await fetch(`/api/events/${eventId}`, {
                        method: 'PUT',
                        headers: { 'Authorization': `Bearer ${token}`, 'Content-Type': 'application/json', 'Accept': 'application/json' },
                        body: JSON.stringify(eventData)
                    });
                    if (!response.ok) throw new Error('Falha ao guardar as alterações.');
                    showAlert('Evento atualizado com sucesso!', 'success');
                } catch (error) {
                    showAlert(error.message, 'danger');
                }
            };

            const showAlert = (message, type = 'success') => {
                const alertContainer = document.getElementById('alert-container');
                alertContainer.innerHTML = `<div class="alert alert-${type}" role="alert">${message}</div>`;
                setTimeout(() => { alertContainer.innerHTML = ''; }, 4000);
            };

            fetchAndRenderForm();
        });
    </script>
@endpush
