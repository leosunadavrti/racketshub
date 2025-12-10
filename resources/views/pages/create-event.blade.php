@extends('layouts.app')

@section('title', __('Criar Novo Evento'))

{{-- ========================================================================= --}}
{{-- ESTILOS CSS ESPECÍFICOS PARA ESTA PÁGINA --}}
{{-- ========================================================================= --}}
@push('styles')
    <link rel="stylesheet" href="{{ asset('materialize/assets/vendor/libs/bs-stepper/bs-stepper.css') }}" />
    <link rel="stylesheet" href="{{ asset('materialize/assets/vendor/libs/select2/select2.css') }}" />
@endpush


{{-- ========================================================================= --}}
{{-- CONTEÚDO PRINCIPAL DA PÁGINA --}}
{{-- ========================================================================= --}}
@section('content')

    <h4 class="py-3 mb-4">
        <span class="text-muted fw-light">{{ __('Eventos') }} /</span> {{ __('Criar Novo Evento') }}
    </h4>

    <div id="wizard-create-event" class="bs-stepper wizard-vertical vertical mt-2">

        {{-- CABEÇALHO DOS PASSOS (MENU LATERAL) --}}
        <div class="bs-stepper-header gap-lg-2">
            <div class="step" data-target="#step-event-details">
                <button type="button" class="step-trigger">
                    <span class="bs-stepper-circle"><i class="ti ti-file-text"></i></span>
                    <span class="bs-stepper-label d-flex flex-column align-items-start">
                        <span class="bs-stepper-title">{{ __('Detalhes do Evento') }}</span>
                        <span class="bs-stepper-subtitle">{{ __('Configuração principal') }}</span>
                    </span>
                </button>
            </div>
            <div class="line"></div>
            <div class="step" data-target="#step-categories">
                <button type="button" class="step-trigger">
                    <span class="bs-stepper-circle"><i class="ti ti-layout-grid"></i></span>
                    <span class="bs-stepper-label d-flex flex-column align-items-start">
                        <span class="bs-stepper-title">{{ __('Categorias') }}</span>
                        <span class="bs-stepper-subtitle">{{ __('Adicione as categorias') }}</span>
                    </span>
                </button>
            </div>
            <div class="line"></div>
            <div class="step" data-target="#step-review">
                <button type="button" class="step-trigger">
                    <span class="bs-stepper-circle"><i class="ti ti-check"></i></span>
                    <span class="bs-stepper-label d-flex flex-column align-items-start">
                        <span class="bs-stepper-title">{{ __('Revisar & Completar') }}</span>
                        <span class="bs-stepper-subtitle">{{ __('Lançar o evento!') }}</span>
                    </span>
                </button>
            </div>
        </div>

        {{-- CONTEÚDO DOS PASSOS --}}
        <div class="bs-stepper-content">
            <form id="wizard-create-event-form" onSubmit="return false">

                <!-- Detalhes do Evento -->
                <div id="step-event-details" class="content">
                    <div class="row g-3">
                        <div class="col-12">
                            <img class="img-fluid border rounded-3" src="{{ asset('materialize/assets/img/illustrations/event.png') }}" alt="Event Illustration" />
                        </div>
                        <div class="col-sm-6">
                            <label for="name" class="form-label">{{ __('Nome do Evento') }}</label>
                            <input type="text" id="name" name="name" class="form-control" placeholder="{{ __('Ex: Torneio de Verão') }}" required />
                        </div>
                        <div class="col-sm-6">
                            <label for="type" class="form-label">{{ __('Tipo de Jogo') }}</label>
                            <select class="select2 form-select" id="type" name="type" required>
                                <option label=" "></option>
                                <option value="singles">{{ __('Simples') }}</option>
                                <option value="doubles">{{ __('Dupla') }}</option>
                                <option value="mixed">{{ __('Misto') }}</option>
                                <option value="teams">{{ __('Times') }}</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label for="description" class="form-label">{{ __('Descrição') }}</label>
                            <textarea class="form-control" id="description" name="description" rows="3" placeholder="{{ __('Uma breve descrição sobre o evento...') }}"></textarea>
                        </div>

                        <div class="col-sm-12">
                            <label for="sport" class="form-label">{{ __('Desporto') }}</label>
                            <select class="select2 form-select" id="sport" name="sport" required>
                                <option label=" "></option>
                                <option value="tennis">{{ __('Tênis') }}</option>
                                <option value="table_tennis">{{ __('Tênis de mesa') }}</option>
                                <option value="padel">{{ __('Padel') }}</option>
                                <option value="pickleball">{{ __('Pickleball') }}</option>
                                <option value="beach_tennis">{{ __('Beach Tênis') }}</option>
                                <option value="racquetball">{{ __('Raquetinha') }}</option>
                            </select>
                        </div>

                        <!-- Secção de Regras Dinâmicas -->
                        <div id="scoring-rules-container" class="row g-3 mt-2 mx-0">
                            <!-- Campos Comuns -->
                            <div class="col-sm-6 rule-field common-rule">
                                <label class="form-label">{{ __('Sets por Jogo') }}</label>
                                <input type="number" name="rules[sets_per_match]" class="form-control" value="3" />
                            </div>

                            <!-- Regras Específicas de Ténis -->
                            <div class="col-sm-6 rule-field tennis-rule d-none">
                                <label class="form-label">{{ __('Games por Set') }}</label>
                                <input type="number" name="rules[games_per_set]" class="form-control" value="6" />
                            </div>
                            <div class="col-sm-6 rule-field tennis-rule d-none">
                                <label class="form-label">{{ __('Tem Tie-break nos sets?') }}</label>
                                <select name="rules[set_tiebreak]" class="form-select">
                                    <option value="true">{{ __('Sim') }}</option>
                                    <option value="false">{{ __('Não') }}</option>
                                </select>
                            </div>
                            <div class="col-sm-6 rule-field tennis-rule d-none">
                                <label class="form-label">{{ __('Pontuação do Tie-break') }}</label>
                                <input type="number" name="rules[set_tiebreak_score]" class="form-control" value="7" />
                            </div>
                            <div class="col-sm-6 rule-field tennis-rule d-none">
                                <label class="form-label">{{ __('Formato do Último Set') }}</label>
                                <select name="rules[final_set_format]" class="form-select">
                                    <option value="super_tiebreak">{{ __('Super Tie-break') }}</option>
                                    <option value="advantage">{{ __('Vantagem (sem Tie-break)') }}</option>
                                </select>
                            </div>
                            <div class="col-sm-6 rule-field tennis-rule d-none">
                                <label class="form-label">{{ __('Pontuação do Super Tie-break') }}</label>
                                <input type="number" name="rules[super_tiebreak_score]" class="form-control" value="10" />
                            </div>


                            <!-- Regras Específicas de Pickleball/Padel/Beach Tennis -->
                            <div class="col-sm-6 rule-field pickleball-rule padel-rule beach_tennis-rule table_tennis-rule racquetball-rule d-none">
                                <label class="form-label">{{ __('Pontuação para Vencer') }}</label>
                                <input type="number" name="rules[score_to_win]" class="form-control" value="11" />
                            </div>
                            <div class="col-sm-6 rule-field pickleball-rule padel-rule beach_tennis-rule table_tennis-rule racquetball-rule d-none">
                                <label class="form-label">{{ __('Vencer por 2 pontos?') }}</label>
                                <select name="rules[win_by_two]" class="form-select">
                                    <option value="true">{{ __('Sim') }}</option>
                                    <option value="false">{{ __('Não') }}</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-12 d-flex justify-content-end">
                            <button class="btn btn-primary btn-next">
                                <span class="align-middle me-sm-1">{{ __('Próximo') }}</span>
                                <i class="ti ti-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Categorias -->
                <div id="step-categories" class="content">
                    <div class="content-header mb-4">
                        <h6 class="mb-0">{{ __('Categorias do Evento') }}</h6>
                        <small>{{ __('Adicione pelo menos uma categoria.') }}</small>
                    </div>

                    <div id="category-repeater-container">
                        <!-- As linhas de categoria serão adicionadas aqui pelo JavaScript -->
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <button type="button" class="btn btn-primary" id="add-category-btn">
                                <i class="ti ti-plus me-1"></i>
                                <span class="align-middle">{{ __('Adicionar Categoria') }}</span>
                            </button>
                        </div>
                    </div>

                    <div class="col-12 d-flex justify-content-between mt-4">
                        <button class="btn btn-label-secondary btn-prev">
                            <i class="ti ti-arrow-left me-sm-1"></i>
                            <span class="align-middle">{{ __('Anterior') }}</span>
                        </button>
                        <button class="btn btn-primary btn-next">
                            <span class="align-middle me-sm-1">{{ __('Próximo') }}</span>
                            <i class="ti ti-arrow-right"></i>
                        </button>
                    </div>
                </div>

                <!-- Revisão -->
                <div id="step-review" class="content">
                    <div id="alert-container"></div>
                    <div class="col-12">
                        <h5 class="text-center">{{ __('Quase pronto!') }}</h5>
                        <p class="text-center">{{ __('Revise os detalhes abaixo e clique em finalizar para criar o seu evento.') }}</p>

                        <div class="card">
                            <div class="card-body">
                                <div id="review-details">
                                    {{-- O resumo será preenchido aqui pelo JavaScript --}}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 d-flex justify-content-between mt-4">
                        <button class="btn btn-label-secondary btn-prev">
                            <i class="ti ti-arrow-left me-sm-1"></i>
                            <span class="align-middle">{{ __('Anterior') }}</span>
                        </button>
                        <button class="btn btn-success btn-submit btn-submit-loading">
                            <span class="align-middle">{{ __('Finalizar') }}</span>
                            <i class="ti ti-check ms-sm-1"></i>
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>
@endsection


{{-- ========================================================================= --}}
{{-- SCRIPTS JS ESPECÍFICOS PARA ESTA PÁGINA --}}
{{-- ========================================================================= --}}
@push('scripts')
    {{-- Libs --}}
    <script src="{{ asset('materialize/assets/vendor/libs/bs-stepper/bs-stepper.js') }}"></script>
    <script src="{{ asset('materialize/assets/vendor/libs/select2/select2.js') }}"></script>

    {{-- Script de inicialização --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const wizardElement = document.querySelector('#wizard-create-event');
            if (!wizardElement) return;

            const stepper = new Stepper(wizardElement, { linear: false });
            const form = document.getElementById('wizard-create-event-form');

            // Botões de Navegação
            const nextButtons = wizardElement.querySelectorAll('.btn-next');
            nextButtons.forEach(btn => {
                btn.addEventListener('click', () => {
                    if(stepper._currentIndex === 1) { // Se estiver no passo das categorias
                        populateReview();
                    }
                    stepper.next()
                });
            });

            const prevButtons = wizardElement.querySelectorAll('.btn-prev');
            prevButtons.forEach(btn => {
                btn.addEventListener('click', () => stepper.previous());
            });

            // Lógica para o repetidor de categorias
            const categoryContainer = document.getElementById('category-repeater-container');
            const addCategoryBtn = document.getElementById('add-category-btn');

            const addCategoryRow = () => {
                const newRow = document.createElement('div');
                newRow.classList.add('row', 'g-3', 'mb-3', 'border', 'p-3', 'rounded', 'align-items-center');
                newRow.innerHTML = `
                    <div class="col-sm-5">
                        <label class="form-label">{{ __('Nome da Categoria') }}</label>
                        <input type="text" data-field="name" class="form-control" placeholder="{{ __('Ex: Singulares Masculino A') }}" required />
                    </div>
                    <div class="col-sm-3">
                        <label class="form-label">{{ __('Formato') }}</label>
                        <select data-field="format" class="form-select" required>
                            <option value="grupos_e_playoff">{{ __('Grupos & Playoff') }}</option>
                            <option value="simples">{{ __('Eliminatória Simples') }}</option>
                        </select>
                    </div>
                    <div class="col-sm-2">
                        <label class="form-label">{{ __('Max.') }}</label>
                        <input type="number" data-field="max_participants" class="form-control" placeholder="16" />
                    </div>
                    <div class="col-sm-2">
                        <button type="button" class="btn btn-danger btn-remove-category mt-4">{{ __('Remover') }}</button>
                    </div>
                `;
                categoryContainer.appendChild(newRow);
                newRow.querySelector('.btn-remove-category').addEventListener('click', function() {
                    this.closest('.row').remove();
                });
            };
            addCategoryBtn.addEventListener('click', addCategoryRow);
            addCategoryRow(); // Adiciona a primeira linha por defeito

            // Lógica para as regras dinâmicas
            const sportSelect = $('#sport'); // Usar jQuery para o seletor
            const rulesContainer = document.getElementById('scoring-rules-container');
            const handleSportChange = () => {
                const selectedSport = sportSelect.val(); // Usar .val() do jQuery
                rulesContainer.querySelectorAll('.rule-field').forEach(field => {
                    if (!field.classList.contains('common-rule')) {
                        field.classList.add('d-none');
                    }
                });
                if (selectedSport) {
                    rulesContainer.querySelectorAll(`.${selectedSport}-rule`).forEach(field => {
                        field.classList.remove('d-none');
                    });
                }
            };
            sportSelect.on('change', handleSportChange);

            // Função para preencher a revisão
            const populateReview = () => {
                const reviewDetails = document.getElementById('review-details');

                // Coleta de dados
                const eventName = document.getElementById('name').value;
                const eventType = document.getElementById('type').options[document.getElementById('type').selectedIndex].text;
                const eventSport = document.getElementById('sport').options[document.getElementById('sport').selectedIndex].text;
                const eventDesc = document.getElementById('description').value;

                let rulesHtml = '<ul class="list-group list-group-flush">';
                rulesContainer.querySelectorAll('.rule-field:not(.d-none) select, .rule-field:not(.d-none) input').forEach(input => {
                    const label = input.previousElementSibling.textContent;
                    let value = input.tagName === 'SELECT' ? input.options[input.selectedIndex].text : input.value;
                    if(value) {
                        rulesHtml += `<li class="list-group-item d-flex justify-content-between align-items-center">${label}: <strong>${value}</strong></li>`;
                    }
                });
                rulesHtml += '</ul>';

                let categoriesHtml = '';
                const categoryRows = document.querySelectorAll('#category-repeater-container .row');
                if (categoryRows.length === 0) {
                    categoriesHtml = `<p class="mb-0">{{ __('Nenhuma categoria adicionada.') }}</p>`;
                } else {
                    categoriesHtml = '<ul class="list-group list-group-flush">';
                    categoryRows.forEach(row => {
                        const name = row.querySelector('[data-field="name"]').value;
                        const format = row.querySelector('[data-field="format"]').options[row.querySelector('[data-field="format"]').selectedIndex].text;
                        const max = row.querySelector('[data-field="max_participants"]').value;
                        categoriesHtml += `<li class="list-group-item">${name || 'Categoria sem nome'} <small>(${format})</small>${max ? ` - ${max} vagas` : ''}</li>`;
                    });
                    categoriesHtml += '</ul>';
                }

                reviewDetails.innerHTML = `
                    <h5 class="mb-3">Detalhes do Evento</h5>
                    <dl class="row">
                        <dt class="col-sm-3">Nome</dt>
                        <dd class="col-sm-9">${eventName}</dd>

                        <dt class="col-sm-3">Tipo de Jogo</dt>
                        <dd class="col-sm-9">${eventType}</dd>

                        <dt class="col-sm-3">Desporto</dt>
                        <dd class="col-sm-9">${eventSport}</dd>

                        <dt class="col-sm-3">Descrição</dt>
                        <dd class="col-sm-9">${eventDesc || 'N/A'}</dd>
                    </dl>
                    <hr class="my-4">
                    <h5 class="mb-3">Regras de Pontuação</h5>
                    ${rulesHtml}
                    <hr class="my-4">
                    <h5 class="mb-3">Categorias</h5>
                    ${categoriesHtml}
                `;
            };

            // Botão de Submissão
            const submitButton = wizardElement.querySelector('.btn-submit');
            submitButton.addEventListener('click', async () => {
                const token = window.RacketHub.token;
                if (!token) return;

                // Coleta de dados
                const eventData = {
                    name: document.getElementById('name').value,
                    type: document.getElementById('type').value,
                    description: document.getElementById('description').value,
                    sport: document.getElementById('sport').value,
                    rules: {},
                    categories: []
                };
                // Coleta as regras visíveis
                rulesContainer.querySelectorAll('.rule-field:not(.d-none) select, .rule-field:not(.d-none) input').forEach(input => {
                    const name = input.name.match(/rules\[(.*?)\]/)[1];
                    eventData.rules[name] = input.value;
                });
                // Coleta as categorias
                const categoryRows = document.querySelectorAll('#category-repeater-container .row');
                categoryRows.forEach(row => {
                    eventData.categories.push({
                        name: row.querySelector('[data-field="name"]').value,
                        format: row.querySelector('[data-field="format"]').value,
                        max_participants: row.querySelector('[data-field="max_participants"]').value || null
                    });
                });

                try {
                    const response = await fetch('/api/events', {
                        method: 'POST',
                        headers: { 'Authorization': `Bearer ${token}`, 'Content-Type': 'application/json', 'Accept': 'application/json' },
                        body: JSON.stringify(eventData)
                    });
                    const result = await response.json();
                    if (!response.ok) { throw new Error(result.message || 'Falha ao criar o evento.'); }
                    showAlert('Evento criado com sucesso!', 'success');
                } catch (error) {
                    showAlert(error.message, 'danger');
                }
            });

            // Inicializa o Select2
            $('.select2').each(function () {
                var $this = $(this);
                $this.wrap('<div class="position-relative"></div>');
                $this.select2({ placeholder: 'Selecione um valor', dropdownParent: $this.parent() });
            });

            // Função de Alerta
            const showAlert = (message, type = 'success') => {
                const alertContainer = document.getElementById('alert-container');
                alertContainer.innerHTML = `<div class="alert alert-${type}" role="alert">${message}</div>`;
            };
        });
    </script>
@endpush
