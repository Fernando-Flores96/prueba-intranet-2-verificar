<!-- Page Sidebar Start-->

<style>

    /* Links inactivos */
    .page-wrapper.compact-wrapper .page-body-wrapper div.sidebar-wrapper .sidebar-main .sidebar-links .simplebar-wrapper .simplebar-mask .simplebar-content-wrapper .simplebar-content > li .sidebar-link {
        color: #2b2b2b !important;
        transition: all 0.3s ease;
    }
    .page-wrapper.compact-wrapper .page-body-wrapper div.sidebar-wrapper .sidebar-main .sidebar-links .simplebar-wrapper .simplebar-mask .simplebar-content-wrapper .simplebar-content > li .sidebar-link span {
        color: #2b2b2b !important;
        transition: all 0.3s ease;
    }
    .page-wrapper.compact-wrapper .page-body-wrapper div.sidebar-wrapper .sidebar-main .sidebar-links .simplebar-wrapper .simplebar-mask .simplebar-content-wrapper .simplebar-content > li .sidebar-link i {
        color: #2b2b2b !important;
        transition: all 0.3s ease;
    }

    /* Links activos */
    .page-wrapper.compact-wrapper .page-body-wrapper div.sidebar-wrapper .sidebar-main .sidebar-links .simplebar-wrapper .simplebar-mask .simplebar-content-wrapper .simplebar-content > li .sidebar-link.active,
    .page-wrapper.compact-wrapper .page-body-wrapper div.sidebar-wrapper .sidebar-main .sidebar-links .simplebar-wrapper .simplebar-mask .simplebar-content-wrapper .simplebar-content > li .sidebar-link.active:hover {
        transition: all 0.5s ease;
        position: relative;
        background-color: rgba(var(--ait-primary-rgb)) !important;
    }
    .page-wrapper.compact-wrapper .page-body-wrapper div.sidebar-wrapper .sidebar-main .sidebar-links .simplebar-wrapper .simplebar-mask .simplebar-content-wrapper .simplebar-content > li .sidebar-link.active span {
        color: white !important;
    }
    .page-wrapper.compact-wrapper .page-body-wrapper div.sidebar-wrapper .sidebar-main .sidebar-links .simplebar-wrapper .simplebar-mask .simplebar-content-wrapper .simplebar-content > li .sidebar-link.active i {
        color: white !important;
    }

    /* Indicador lateral del link  */
    .page-wrapper.compact-wrapper .page-body-wrapper div.sidebar-wrapper .sidebar-main .sidebar-links .simplebar-wrapper .simplebar-mask .simplebar-content-wrapper .simplebar-content > li .sidebar-link.active::after {
        position: absolute;
        content: "";
        width: 4px;
        height: 35px;
        right: 0;
        top: 50%;
        transform: translateY(-50%);
        background-color: rgba(var(--ait-secondary-rgb));
        border-radius: 5px 0px 0px 5px;
        opacity: 1;
        visibility: hidden;
    }

    /* Hover sobre links inactivos */
    .page-wrapper.compact-wrapper .page-body-wrapper div.sidebar-wrapper .sidebar-main .sidebar-links .simplebar-wrapper .simplebar-mask .simplebar-content-wrapper .simplebar-content > li.sidebar-list:hover > a.sidebar-link:not(.active):hover {
        background-color: rgba(var(--ait-primary-rgb), 0.15) !important;
        transition: all 0.3s ease;
    }

    /* Modo Oscuro */

    /* Links inactivos */
    body.dark-only .page-wrapper.compact-wrapper .page-body-wrapper div.sidebar-wrapper .sidebar-main .sidebar-links .simplebar-wrapper .simplebar-mask .simplebar-content-wrapper .simplebar-content > li .sidebar-link {
        color: #e0e0e0 !important;
    }
    body.dark-only .page-wrapper.compact-wrapper .page-body-wrapper div.sidebar-wrapper .sidebar-main .sidebar-links .simplebar-wrapper .simplebar-mask .simplebar-content-wrapper .simplebar-content > li .sidebar-link span {
        color: #e0e0e0 !important;
    }
    body.dark-only .page-wrapper.compact-wrapper .page-body-wrapper div.sidebar-wrapper .sidebar-main .sidebar-links .simplebar-wrapper .simplebar-mask .simplebar-content-wrapper .simplebar-content > li .sidebar-link i {
        color: #e0e0e0 !important;
    }

    /* Links activos */
    body.dark-only .page-wrapper.compact-wrapper .page-body-wrapper div.sidebar-wrapper .sidebar-main .sidebar-links .simplebar-wrapper .simplebar-mask .simplebar-content-wrapper .simplebar-content > li .sidebar-link.active,
    body.dark-only .page-wrapper.compact-wrapper .page-body-wrapper div.sidebar-wrapper .sidebar-main .sidebar-links .simplebar-wrapper .simplebar-mask .simplebar-content-wrapper .simplebar-content > li .sidebar-link.active:hover {
        background-color: rgba(var(--ait-primary-rgb)) !important;
    }
    body.dark-only .page-wrapper.compact-wrapper .page-body-wrapper div.sidebar-wrapper .sidebar-main .sidebar-links .simplebar-wrapper .simplebar-mask .simplebar-content-wrapper .simplebar-content > li .sidebar-link.active span {
        color: white !important;
    }
    body.dark-only .page-wrapper.compact-wrapper .page-body-wrapper div.sidebar-wrapper .sidebar-main .sidebar-links .simplebar-wrapper .simplebar-mask .simplebar-content-wrapper .simplebar-content > li .sidebar-link.active i {
        color: white !important;
    }

    /* Hover sobre links inactivos */
    body.dark-only .page-wrapper.compact-wrapper .page-body-wrapper div.sidebar-wrapper .sidebar-main .sidebar-links .simplebar-wrapper .simplebar-mask .simplebar-content-wrapper .simplebar-content > li.sidebar-list:hover > a.sidebar-link:not(.active):hover {
        background-color: rgba(var(--ait-primary-rgb), 0.15) !important;
    }

    .sidebar-user-profile .card {
        background-color: #ffffff;
        transition: all 0.3s ease;
    }
    .sidebar-user-profile .user-name {
        color: #2b2b2b;
    }
    body.dark-only .sidebar-user-profile .card {
        background-color: #262932;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3) !important;
    }
    body.dark-only .sidebar-user-profile .text-muted {
        color: #98a6ad !important;
    }
    body.dark-only .sidebar-user-profile .user-name {
        color: #e0e0e0 !important;
    }
    .close_icon .sidebar-user-profile {
        display: none !important;
    }

    .avatar-story {
        position: relative;
        width: 75%;
        aspect-ratio: 1 / 1;
        margin: 0 auto;
        padding: 4px;
        border-radius: 50%;
    }
    .avatar-story::before {
        content: "";
        position: absolute;
        inset: 0;
        border-radius: 50%;
        background: conic-gradient(var(--ait-primary) 0deg 55deg,
                transparent 55deg 60deg,
                var(--ait-secondary) 60deg 115deg,
                transparent 115deg 120deg,
                var(--ait-primary) 120deg 175deg,
                transparent 175deg 180deg,
                var(--ait-secondary) 180deg 235deg,
                transparent 235deg 240deg,
                var(--ait-primary) 240deg 295deg,
                transparent 295deg 300deg,
                var(--ait-secondary) 300deg 355deg,
                transparent 355deg 360deg);
    }
    .avatar-story img {
        position: relative;
        z-index: 1;
        width: 100%;
        height: 100%;
        display: block;
        object-fit: cover;
        border: 3px solid #fff;
        border-radius: 50%;
    }
</style>
<div class="sidebar-wrapper" data-sidebar-layout="stroke-svg">
    <div>
        <div class="logo-wrapper">
            <a href="{{ route('layout_light') }}">
                <img class="img-fluid for-light" src="{{ asset('img/logo/logo_completo.png') }}"
                    style="width: 180px; height: auto;" alt="logo">
                <img class="img-fluid for-dark" src="{{ asset('img/logo/logo_completo_dark.png') }}"
                    style="width: 180px; height: auto;" alt="logo">
            </a>
            <div class="back-btn"><i class="fa-solid fa-angle-left"></i></div>
            <div class="toggle-sidebar"><i class="status_toggle middle sidebar-toggle" data-feather="grid"> </i></div>
        </div>
        <div class="logo-icon-wrapper">
            <a href="{{ route('layout_light') }}">
                <img class="img-fluid" src="{{ asset('img/logo/logo.png') }}" style="width: 35px; height: 35px;" alt="">
            </a>
        </div>
        {{-- perfil usuario --}}

        <nav class="sidebar-main">
            <div class="left-arrow" id="left-arrow">
                <i data-feather="arrow-left">
                </i>
            </div>
            <div id="sidebar-menu">
                <ul class="sidebar-links" id="simple-bar">
                    <li class="back-btn m-0">
                        <div class="mobile-back text-end">
                            <span>Back</span>
                            <i class="fa-solid fa-angle-right ps-2" aria-hidden="true">
                            </i>
                        </div>
                    </li>

                    <li class="sidebar-list sidebar-user-profile-wrapper mb-3">
                        <div class="sidebar-user-profile px-3">
                            <div class="card shadow-sm rounded-4 px-1 py-2 text-center m-0">
                                <!-- Imagen -->
                                <div class="mb-3">
                                    <div class="avatar-story">
                                        <img src="https://www.ait.gob.bo/wp-content/uploads/2025/07/Claudio-Fernando-Yonathal-Gonzales-Tejada_2635116-250x250.jpg"
                                            alt="Foto de perfil">
                                    </div>
                                </div>
                                <!-- Información -->
                                <h6 class="fw-bold mb-2 user-name" style="font-size: 1rem; line-height: 1.2;">
                                    GONZALES TEJADA CLAUDIO FERNANDO YONATHAL
                                    </i>
                                </h6>
                                <p class="text-muted small user-role m-0" style="font-size: 0.75rem; line-height: 1.2;">
                                    GERENTE DE RECURSOS JUDICIALES
                                </p>
                            </div>
                        </div>
                    </li>
                    {{-- End: Perfil usuario --}}
                    <li class="sidebar-list">
                        <a class="sidebar-link sidebar-title link-nav {{ request()->is('/') ? 'active' : '' }}"
                            href="{{ url('/') }}">
                            <i class="bi bi-house-fill fs-6"></i>
                            <span>Inicio</span>
                        </a>
                    </li>
                    <li class="sidebar-list">
                        <a class="sidebar-link sidebar-title link-nav {{ request()->is('/personal*') ? 'active' : '' }}"
                            href="{{ url('/personal') }}">
                            <i class="bi bi-house-fill fs-6"></i>
                            <span>Personal AIT</span>
                        </a>
                    </li>
                    <li class="sidebar-list">
                        <a class="sidebar-link sidebar-title link-nav {{ request()->is('/organigrama*') ? 'active' : '' }}"
                            href="{{ url('/organigrama') }}">
                            <i class="bi bi-house-fill fs-6"></i>
                            <span>Organigrama AIT</span>
                        </a>
                    </li>
                    <li class="sidebar-list">
                        <a class="sidebar-link sidebar-title link-nav {{ request()->is('/auni*') ? 'active' : '' }}"
                            href="{{ url('/auni') }}">
                            <i class="bi bi-house-fill fs-6"></i>
                            <span>AUNI</span>
                        </a>
                    </li>

                </ul>
            </div>
            <div class="right-arrow" id="right-arrow"><i data-feather="arrow-right"></i></div>
        </nav>
    </div>
</div>
<!-- Page Sidebar Ends-->