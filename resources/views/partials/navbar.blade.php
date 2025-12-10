{{-- resources/views/partials/navbar.blade.php --}}
<nav class="layout-navbar navbar navbar-expand-xl align-items-center" id="layout-navbar">
    <div class="container-xxl">
        <div class="navbar-brand app-brand demo d-none d-xl-flex py-0 me-6">
            <a href="{{ url('/') }}" class="app-brand-link gap-2">
                <span class="app-brand-logo demo">
                    <img src="{{ asset('materialize/assets/img/branding/logo.png') }}" alt="Sua Logo" style="height: 50px; width: auto;">
                </span>
                <span class="app-brand-text demo menu-text fw-semibold ms-1">Match Master</span>
            </a>

            <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-xl-none">
                <i class="icon-base ri ri-close-line icon-sm"></i>
            </a>
        </div>

        <div class="layout-menu-toggle navbar-nav align-items-xl-center me-4 me-xl-0 d-xl-none">
            <a class="nav-item nav-link px-0 me-xl-6" href="javascript:void(0)">
                <i class="icon-base ri ri-menu-line icon-22px"></i>
            </a>
        </div>

        <div class="navbar-nav-right d-flex align-items-center justify-content-end" id="navbar-collapse">
            <ul class="navbar-nav flex-row align-items-center ms-md-auto">
                <li class="nav-item navbar-search-wrapper me-sm-2 me-xl-0">
                    <a class="nav-item nav-link search-toggler px-0" href="javascript:void(0);">
                        <span class="d-inline-block text-body-secondary fw-normal" id="autocomplete"></span>
                    </a>
                </li>
                <li class="nav-item dropdown-language dropdown me-sm-2 me-xl-0">
                    <a
                        class="nav-link dropdown-toggle hide-arrow btn btn-icon btn-text-secondary rounded-pill"
                        href="javascript:void(0);"
                        data-bs-toggle="dropdown">
                        <i class="icon-base ri ri-translate-2 icon-22px"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item" href="javascript:void(0);" data-language="en" data-text-direction="ltr">
                                <span>English</span>
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="javascript:void(0);" data-language="fr" data-text-direction="ltr">
                                <span>Spanish</span>
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="javascript:void(0);" data-language="ar" data-text-direction="rtl">
                                <span>Portuguese</span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item dropdown me-sm-2 me-xl-0">
                    <a
                        class="nav-link dropdown-toggle hide-arrow btn btn-icon btn-text-secondary rounded-pill"
                        id="nav-theme"
                        href="javascript:void(0);"
                        data-bs-toggle="dropdown">
                        <i class="icon-base ri ri-sun-line icon-22px theme-icon-active"></i>
                        <span class="d-none ms-2" id="nav-theme-text">Toggle theme</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="nav-theme-text">
                        <li>
                            <button
                                type="button"
                                class="dropdown-item align-items-center active"
                                data-bs-theme-value="light"
                                aria-pressed="false">
                                <span><i class="icon-base ri ri-sun-line icon-22px me-3" data-icon="sun-line"></i>Light</span>
                            </button>
                        </li>
                        <li>
                            <button
                                type="button"
                                class="dropdown-item align-items-center"
                                data-bs-theme-value="dark"
                                aria-pressed="true">
                                <span><i class="icon-base ri ri-moon-clear-line icon-22px me-3" data-icon="moon-clear-line"></i>Dark</span>
                            </button>
                        </li>
                        <li>
                            <button
                                type="button"
                                class="dropdown-item align-items-center"
                                data-bs-theme-value="system"
                                aria-pressed="false">
                                <span><i class="icon-base ri ri-computer-line icon-22px me-3" data-icon="computer-line"></i>System</span>
                            </button>
                        </li>
                    </ul>
                </li>
                <li class="nav-item dropdown-shortcuts navbar-dropdown dropdown me-sm-2 me-xl-0">
                    <a
                        class="nav-link dropdown-toggle hide-arrow btn btn-icon btn-text-secondary rounded-pill"
                        href="javascript:void(0);"
                        data-bs-toggle="dropdown"
                        data-bs-auto-close="outside"
                        aria-expanded="false">
                        <i class="icon-base ri ri-star-smile-line icon-22px"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end p-0">
                        <div class="dropdown-menu-header border-bottom">
                            <div class="dropdown-header d-flex align-items-center py-3">
                                <h6 class="mb-0 me-auto">Atalhos</h6>
                            </div>
                        </div>
                        <div class="dropdown-shortcuts-list scrollable-container">
                            <div class="row row-bordered overflow-visible g-0">
                                <div class="dropdown-shortcuts-item col">
                                    <span class="dropdown-shortcuts-icon rounded-circle mb-3">
                                      <i class="icon-base ri ri-calendar-line icon-26px text-heading"></i>
                                    </span>
                                    <a href="{{ url('app-calendar') }}" class="stretched-link">Calendário</a>
                                    <small>Próximas partidas</small>
                                </div>
                                <div class="dropdown-shortcuts-item col">
                                    <span class="dropdown-shortcuts-icon rounded-circle mb-3">
                                      <i class="icon-base ri ri-ticket-2-line icon-26px text-heading"></i>
                                    </span>
                                    <a href="{{ url('tickets') }}" class="stretched-link">Vouchers</a>
                                    <small>Cupons de desconto</small>
                                </div>
                            </div>
                            <div class="row row-bordered overflow-visible g-0">
                                <div class="dropdown-shortcuts-item col">
                                    <span class="dropdown-shortcuts-icon rounded-circle mb-3">
                                      <i class="icon-base ri ri-user-line icon-26px text-heading"></i>
                                    </span>
                                    <a href="{{ url('#') }}" class="stretched-link">Amigos</a>
                                    <small>Desafie seus amigos</small>
                                </div>
                                <div class="dropdown-shortcuts-item col">
                                    <span class="dropdown-shortcuts-icon rounded-circle mb-3">
                                      <i class="icon-base ri ri-pin-distance-line icon-26px text-heading"></i>
                                    </span>
                                    <a href="{{ url('my-events') }}" class="stretched-link">Eventos</a>
                                    <small>Eventos próximos</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </li>
                {{-- O <li> principal do dropdown --}}
                <li class="nav-item dropdown-notifications navbar-dropdown dropdown me-4 me-xl-1">
                    <a
                        class="nav-link dropdown-toggle hide-arrow btn btn-icon btn-text-secondary rounded-pill"
                        href="javascript:void(0);"
                        data-bs-toggle="dropdown"
                        data-bs-auto-close="outside"
                        aria-expanded="false">
                        <i class="icon-base ri ri-notification-2-line icon-22px"></i>
                        <span class="position-absolute top-0 start-50 translate-middle-y badge badge-dot bg-danger mt-2 border"></span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end py-0">
                        <li class="dropdown-menu-header border-bottom py-50">
                            <div class="dropdown-header d-flex align-items-center py-2">
                                <h6 class="mb-0 me-auto">Notificações</h6>
                                <div class="d-flex align-items-center h6 mb-0">
                                    <span class="badge rounded-pill bg-label-primary fs-xsmall me-2">8 Novas</span>
                                    <a
                                        href="javascript:void(0)"
                                        class="dropdown-notifications-all p-2"
                                        data-bs-toggle="tooltip"
                                        data-bs-placement="top"
                                        title="Marcar todas como lidas">
                                        <i class="icon-base ri ri-mail-open-line text-heading"></i>
                                    </a>
                                </div>
                            </div>
                        </li>
                        <li class="dropdown-notifications-list scrollable-container">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item list-group-item-action dropdown-notifications-item">
                                    <div class="d-flex">
                                        <div class="flex-shrink-0 me-3">
                                            <div class="avatar">
                                                {{-- CAMINHO CORRIGIDO --}}
                                                <img src="{{ asset('materialize/assets/img/avatars/1.png') }}" alt="avatar" class="rounded-circle" />
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="small mb-1">Parabéns, Leo 🎉</h6>
                                            <small class="mb-1 d-block text-body">Venceu a partida contra Annuar</small>
                                            <small class="text-body-secondary">1h atrás</small>
                                        </div>
                                        <div class="flex-shrink-0 dropdown-notifications-actions">
                                            <a href="javascript:void(0)" class="dropdown-notifications-read"><span class="badge badge-dot"></span></a>
                                            <a href="javascript:void(0)" class="dropdown-notifications-archive"><span class="icon-base ri ri-close-line"></span></a>
                                        </div>
                                    </div>
                                </li>
                                <li class="list-group-item list-group-item-action dropdown-notifications-item">
                                    <div class="d-flex">
                                        <div class="flex-shrink-0 me-3">
                                            <div class="avatar">
                                                <span class="avatar-initial rounded-circle bg-label-danger">CF</span>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="small mb-1">Charles Franklin</h6>
                                            <small class="mb-1 d-block text-body">Aceitou sua conexão</small>
                                            <small class="text-body-secondary">12h atrás</small>
                                        </div>
                                        <div class="flex-shrink-0 dropdown-notifications-actions">
                                            <a href="javascript:void(0)" class="dropdown-notifications-read"><span class="badge badge-dot"></span></a>
                                            <a href="javascript:void(0)" class="dropdown-notifications-archive"><span class="icon-base ri ri-close-line"></span></a>
                                        </div>
                                    </div>
                                </li>
                                <li class="list-group-item list-group-item-action dropdown-notifications-item marked-as-read">
                                    <div class="d-flex">
                                        <div class="flex-shrink-0 me-3">
                                            <div class="avatar">
                                                {{-- CAMINHO CORRIGIDO --}}
                                                <img src="{{ asset('materialize/assets/img/avatars/2.png') }}" alt="avatar" class="rounded-circle" />
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="small mb-1">Nova Mensagem ✉️</h6>
                                            <small class="mb-1 d-block text-body">Você tem uma nova mensagem de Natalie</small>
                                            <small class="text-body-secondary">1h atrás</small>
                                        </div>
                                        <div class="flex-shrink-0 dropdown-notifications-actions">
                                            <a href="javascript:void(0)" class="dropdown-notifications-read"><span class="badge badge-dot"></span></a>
                                            <a href="javascript:void(0)" class="dropdown-notifications-archive"><span class="icon-base ri ri-close-line"></span></a>
                                        </div>
                                    </div>
                                </li>
                                <li class="list-group-item list-group-item-action dropdown-notifications-item marked-as-read">
                                    <div class="d-flex">
                                        <div class="flex-shrink-0 me-3">
                                            <div class="avatar">
                                                <span class="avatar-initial rounded-circle bg-label-success"><i class="icon-base ri ri-ping-pong-line icon-18px"></i></span>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="small mb-1">Novo evento perto de você</h6>
                                            <small class="mb-1 d-block text-body">Um novo evento foi criado.</small>
                                            <small class="text-body-secondary">2 dias atrás</small>
                                        </div>
                                        <div class="flex-shrink-0 dropdown-notifications-actions">
                                            <a href="javascript:void(0)" class="dropdown-notifications-read"><span class="badge badge-dot"></span></a>
                                            <a href="javascript:void(0)" class="dropdown-notifications-archive"><span class="icon-base ri ri-close-line"></span></a>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </li>
                        <li class="border-top">
                            <div class="d-grid p-4">
                                {{-- Em um app real, este link levaria para a página de notificações --}}
                                <a class="btn btn-primary btn-sm d-flex" href="javascript:void(0);">
                                    <small class="align-middle">Ver todas as notificações</small>
                                </a>
                            </div>
                        </li>
                    </ul>
                </li>

                <li class="nav-item navbar-dropdown dropdown-user dropdown">
                    <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                        <div class="avatar avatar-online">
                            <img src="{{ asset('materialize/assets/img/avatars/1.png') }}" alt="avatar" class="rounded-circle" />
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end mt-3 py-2">
                        <li>
                            <a class="dropdown-item" href="{{ url('pages-account-settings-account') }}">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0 me-2">
                                        <div class="avatar avatar-online">
                                            <img src="{{ asset('materialize/assets/img/avatars/1.png') }}" alt="alt" class="w-px-40 h-auto rounded-circle" />
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-0 small">Leo Sunada</h6>
                                        <small class="text-body-secondary">Admin</small>
                                    </div>
                                </div>
                            </a>
                        </li>
                        <li>
                            <div class="dropdown-divider"></div>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ url('/profile') }}">
                                <i class="icon-base ri ri-user-3-line icon-22px me-3"></i><span class="align-middle">My Profile</span>
                            </a>
                        </li>
                        <li>
                            <div class="dropdown-divider"></div>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ url('#') }}">
                                <i class="icon-base ri ri-question-line icon-22px me-3"></i><span class="align-middle">FAQ</span>
                            </a>
                        </li>
                        <li>
                            <div class="d-grid px-4 pt-2 pb-1">
                                <a class="btn btn-sm btn-danger d-flex" href="{{ url('auth-login-cover') }}" target="_blank">
                                    <small class="align-middle">Logout</small>
                                    <i class="icon-base ri ri-logout-box-r-line ms-2 icon-16px"></i>
                                </a>
                            </div>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>
