@extends('layouts.app')

@section('title', 'Configurações da Conta')

@section('content')
    <h4 class="py-3 mb-4">
        <span class="text-muted fw-light">Conta /</span> Configurações
    </h4>

    <div class="row">
        <div class="col-md-12">
            <ul class="nav nav-pills flex-column flex-md-row mb-4">
                <li class="nav-item"><a class="nav-link active" href="javascript:void(0);" data-bs-toggle="pill" data-bs-target="#account-tab"><i class="ti-user-circle me-1 ti-xs"></i> Conta</a></li>
                <li class="nav-item"><a class="nav-link" href="javascript:void(0);" data-bs-toggle="pill" data-bs-target="#security-tab"><i class="ti-lock me-1 ti-xs"></i> Segurança</a></li>
                <li class="nav-item"><a class="nav-link" href="javascript:void(0);" data-bs-toggle="pill" data-bs-target="#notifications-tab"><i class="ti-bell me-1 ti-xs"></i> Notificações</a></li>
            </ul>

            <div class="tab-content p-0">
                <!-- Aba de Conta/Perfil -->
                <div class="tab-pane fade show active" id="account-tab" role="tabpanel">
                    <div class="card mb-4">
                        <h5 class="card-header">Detalhes do Perfil</h5>
                        <div class="card-body">
                            <div class="d-flex align-items-start align-items-sm-center gap-4">
                                <img src="{{ asset('materialize/assets/img/avatars/1.png') }}" alt="user-avatar" class="d-block w-px-100 h-px-100 rounded" id="uploadedAvatar" />
                                <div class="button-wrapper">
                                    <label for="upload" class="btn btn-primary me-2 mb-3" tabindex="0">
                                        <span class="d-none d-sm-block">Carregar nova foto</span>
                                        <i class="ti ti-upload d-block d-sm-none"></i>
                                        <input type="file" id="upload" class="account-file-input" hidden accept="image/png, image/jpeg" />
                                    </label>
                                    <div class="text-muted">Permitido JPG ou PNG. Tamanho máximo de 800K.</div>
                                </div>
                            </div>
                        </div>
                        <hr class="my-0">
                        <div class="card-body">
                            <form id="form-account-settings" onsubmit="return false">
                                <div id="alert-container-account"></div>

                                <!-- Informações Básicas -->
                                <div class="row">
                                    <div class="mb-3 col-md-6">
                                        <label for="name" class="form-label">Nome</label>
                                        <input class="form-control" type="text" id="name" name="name" value="" readonly />
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="email" class="form-label">E-mail</label>
                                        <input class="form-control" type="text" id="email" name="email" value="" readonly />
                                    </div>
                                    <div class="mb-3 col-md-12">
                                        <label for="bio" class="form-label">Biografia</label>
                                        <textarea class="form-control" id="bio" name="bio" rows="3" placeholder="Uma breve descrição sobre si..."></textarea>
                                    </div>
                                </div>

                                <hr class="mt-0" />

                                <!-- Informações Pessoais -->
                                <h5 class="mb-3">Informações Pessoais</h5>
                                <div class="row">
                                    <div class="mb-3 col-md-6">
                                        <label for="nascimento" class="form-label">Data de Nascimento</label>
                                        <input class="form-control" type="date" id="nascimento" name="nascimento" />
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="telefone" class="form-label">Telefone</label>
                                        <input class="form-control" type="text" id="telefone" name="telefone" placeholder="+55 (11) 99999-9999" />
                                    </div>
                                </div>

                                <hr class="mt-0" />

                                <!-- Endereço -->
                                <h5 class="mb-3">Endereço</h5>
                                <div class="row">
                                    <div class="mb-3 col-md-6">
                                        <label for="pais" class="form-label">País</label>
                                        <select id="pais" name="pais" class="form-select">
                                            <option value="">Selecione...</option>
                                            <option value="BR">Brasil</option>
                                            <option value="US">Estados Unidos</option>
                                        </select>
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="cep" class="form-label" id="cep-label">CEP / Zip Code</label>
                                        <input class="form-control" type="text" id="cep" name="cep" />
                                    </div>
                                    <div class="mb-3 col-md-12">
                                        <label for="rua" class="form-label">Rua / Morada</label>
                                        <input class="form-control" type="text" id="rua" name="rua" />
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="cidade" class="form-label">Cidade</label>
                                        <input class="form-control" type="text" id="cidade" name="cidade" />
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="estado" class="form-label" id="estado-label">Estado / Província</label>
                                        <input class="form-control" type="text" id="estado" name="estado" />
                                    </div>
                                </div>

                                <hr class="mt-0" />

                                <!-- Informações de Jogo -->
                                <h5 class="mb-3">Informações de Jogo</h5>
                                <div class="row">
                                    <div class="mb-3 col-md-6">
                                        <label for="peso" class="form-label">Peso</label>
                                        <input class="form-control" type="text" id="peso" name="peso" placeholder="Ex: 75kg" />
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="altura" class="form-label">Altura</label>
                                        <input class="form-control" type="text" id="altura" name="altura" placeholder="Ex: 1.80m" />
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="mao_dominante" class="form-label">Mão Dominante</label>
                                        <select id="mao_dominante" name="mao_dominante" class="form-select">
                                            <option value="">Selecione...</option>
                                            <option value="destro">Destro</option>
                                            <option value="canhoto">Canhoto</option>
                                            <option value="ambidestro">Ambidestro</option>
                                        </select>
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="frequencia_jogo" class="form-label">Frequência de Jogo</label>
                                        <select id="frequencia_jogo" name="frequencia_jogo" class="form-select">
                                            <option value="">Selecione...</option>
                                            <option value="diaria">Diariamente</option>
                                            <option value="semanal">Algumas vezes por semana</option>
                                            <option value="quinzenal">Algumas vezes por mês</option>
                                            <option value="mensal">Raramente</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="mt-2">
                                    <button type="submit" class="btn btn-primary me-2 btn-submit-loading">Guardar Alterações</button>
                                    <button type="reset" class="btn btn-label-secondary">Cancelar</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Aba de Segurança -->
                <div class="tab-pane fade" id="security-tab" role="tabpanel">
                    <div class="card mb-4">
                        <h5 class="card-header">Alterar Senha</h5>
                        <div class="card-body">
                            <form id="form-security-settings" onsubmit="return false">
                                <div id="alert-container-security"></div>
                                <div class="row">
                                    <div class="mb-3 col-md-6 form-password-toggle">
                                        <label class="form-label" for="currentPassword">Senha Atual</label>
                                        <div class="input-group input-group-merge">
                                            <input class="form-control" type="password" name="currentPassword" id="currentPassword" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" />
                                            <span class="input-group-text cursor-pointer"><i class="ti ti-eye-off"></i></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="mb-3 col-md-6 form-password-toggle">
                                        <label class="form-label" for="newPassword">Nova Senha</label>
                                        <div class="input-group input-group-merge">
                                            <input class="form-control" type="password" id="newPassword" name="newPassword" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" />
                                            <span class="input-group-text cursor-pointer"><i class="ti ti-eye-off"></i></span>
                                        </div>
                                    </div>
                                    <div class="mb-3 col-md-6 form-password-toggle">
                                        <label class="form-label" for="confirmNewPassword">Confirmar Nova Senha</label>
                                        <div class="input-group input-group-merge">
                                            <input class="form-control" type="password" name="confirmNewPassword" id="confirmNewPassword" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" />
                                            <span class="input-group-text cursor-pointer"><i class="ti ti-eye-off"></i></span>
                                        </div>
                                    </div>
                                    <div class="col-12 mt-1">
                                        <button type="submit" class="btn btn-primary me-2 btn-submit-loading">Guardar Alterações</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Aba de Notificações -->
                <div class="tab-pane fade" id="notifications-tab" role="tabpanel">
                    <div class="card mb-4">
                        <h5 class="card-header">Notificações</h5>
                        <div class="card-body">
                            <form id="form-notifications-settings" onsubmit="return false">
                                <div id="alert-container-notifications"></div>
                                <div class="row">
                                    <h6 class="text-muted">Receber notificações sobre:</h6>
                                    <div class="col-12">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="notification-invites" checked />
                                            <label class="form-check-label" for="notification-invites">Novos convites de jogo</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="notification-messages" checked />
                                            <label class="form-check-label" for="notification-messages">Novas mensagens no chat</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="notification-events" />
                                            <label class="form-check-label" for="notification-events">Atualizações de eventos em que estou inscrito</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-4">
                                    <button type="submit" class="btn btn-primary me-2 btn-submit-loading">Guardar Alterações</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            setTimeout(() => {
                if (!window.RacketHub || !window.RacketHub.token) return;

                const token = window.RacketHub.token;
                const user = window.RacketHub.user;

                // Lógica da Aba de Conta
                const formAccount = document.getElementById('form-account-settings');
                // Campos Básicos
                const nameInput = document.getElementById('name');
                const emailInput = document.getElementById('email');
                const bioInput = document.getElementById('bio');
                // Campos Pessoais
                const nascimentoInput = document.getElementById('nascimento');
                const telefoneInput = document.getElementById('telefone');
                // Campos de Endereço
                const paisInput = document.getElementById('pais');
                const cepInput = document.getElementById('cep');
                const ruaInput = document.getElementById('rua');
                const cidadeInput = document.getElementById('cidade');
                const estadoInput = document.getElementById('estado');
                const cepLabel = document.getElementById('cep-label');
                const estadoLabel = document.getElementById('estado-label');
                // Campos de Jogo
                const pesoInput = document.getElementById('peso');
                const alturaInput = document.getElementById('altura');
                const maoDominanteInput = document.getElementById('mao_dominante');
                const frequenciaJogoInput = document.getElementById('frequencia_jogo');

                nameInput.value = user.name;
                emailInput.value = user.email;

                // Lógica para mudar os labels do endereço
                paisInput.addEventListener('change', () => {
                    if (paisInput.value === 'BR') {
                        cepLabel.textContent = 'CEP';
                        estadoLabel.textContent = 'Estado';
                    } else if (paisInput.value === 'US') {
                        cepLabel.textContent = 'Zip Code';
                        estadoLabel.textContent = 'State';
                    } else {
                        cepLabel.textContent = 'CEP / Zip Code';
                        estadoLabel.textContent = 'Estado / Província';
                    }
                });

                const loadProfileData = async () => {
                    try {
                        const response = await fetch('/api/profile', {
                            headers: { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json' }
                        });
                        if (!response.ok) throw new Error('Falha ao carregar o perfil.');

                        const profile = await response.json();
                        bioInput.value = profile.bio || '';
                        if (profile.attributes) {
                            nascimentoInput.value = profile.attributes.nascimento || '';
                            telefoneInput.value = profile.attributes.telefone || '';
                            paisInput.value = profile.attributes.pais || '';
                            cepInput.value = profile.attributes.cep || '';
                            ruaInput.value = profile.attributes.rua || '';
                            cidadeInput.value = profile.attributes.cidade || '';
                            estadoInput.value = profile.attributes.estado || '';
                            pesoInput.value = profile.attributes.peso || '';
                            alturaInput.value = profile.attributes.altura || '';
                            maoDominanteInput.value = profile.attributes.mao_dominante || '';
                            frequenciaJogoInput.value = profile.attributes.frequencia_jogo || '';
                            // Dispara o evento de change para atualizar os labels
                            paisInput.dispatchEvent(new Event('change'));
                        }
                    } catch (error) {
                        showAlert('account', error.message, 'danger');
                    }
                };

                formAccount.addEventListener('submit', async (event) => {
                    event.preventDefault();
                    const profileData = {
                        bio: bioInput.value,
                        attributes: {
                            nascimento: nascimentoInput.value,
                            telefone: telefoneInput.value,
                            pais: paisInput.value,
                            cep: cepInput.value,
                            rua: ruaInput.value,
                            cidade: cidadeInput.value,
                            estado: estadoInput.value,
                            peso: pesoInput.value,
                            altura: alturaInput.value,
                            mao_dominante: maoDominanteInput.value,
                            frequencia_jogo: frequenciaJogoInput.value,
                        }
                    };
                    try {
                        const response = await fetch('/api/profile', {
                            method: 'PUT',
                            headers: { 'Authorization': `Bearer ${token}`, 'Content-Type': 'application/json', 'Accept': 'application/json' },
                            body: JSON.stringify(profileData)
                        });
                        if (!response.ok) {
                            const errorData = await response.json();
                            throw new Error(errorData.message || 'Falha ao guardar o perfil.');
                        }
                        showAlert('account', 'Perfil atualizado com sucesso!', 'success');
                    } catch (error) {
                        showAlert('account', error.message, 'danger');
                    }
                };

                loadProfileData();

                // Lógica da Aba de Segurança (placeholder)
                const formSecurity = document.getElementById('form-security-settings');
                formSecurity.addEventListener('submit', (event) => {
                    event.preventDefault();
                    showAlert('security', 'Funcionalidade de alterar senha ainda não implementada.', 'info');
                });

                // Lógica da Aba de Notificações (placeholder)
                const formNotifications = document.getElementById('form-notifications-settings');
                formNotifications.addEventListener('submit', (event) => {
                    event.preventDefault();
                    showAlert('notifications', 'Preferências de notificação guardadas (simulação).', 'success');
                });


                const showAlert = (formType, message, type = 'success') => {
                    const alertContainer = document.getElementById(`alert-container-${formType}`);
                    if (alertContainer) {
                        alertContainer.innerHTML = `<div class="alert alert-${type}" role="alert">${message}</div>`;
                        setTimeout(() => { alertContainer.innerHTML = ''; }, 4000);
                    }
                };

            }, 150);
        });
    </script>
@endpush
