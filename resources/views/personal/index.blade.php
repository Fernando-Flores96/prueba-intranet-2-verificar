@extends('layouts.master')

@section('title', 'Personal AIT')

{{-- @section('css') --}}
{{-- @endsection --}}
<style>
    /* ---------- Buscador ---------- */
    .toolbar-personal {
        border-radius: var(--radius-md, 14px);
    }
    .search-input-wrap {
        position: relative;
    }
    .search-input-wrap i {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-muted, #8C8A9E);
        font-size: 0.95rem;
    }
    .search-input-wrap input {
        padding-left: 2.5rem;
        border-radius: 10px;
    }
    .search-input-wrap input:focus,
    .toolbar-personal select:focus {
        border-color: var(--ait-primary) !important;
        box-shadow: 0 0 0 0.2rem rgba(29, 39, 72, 0.15) !important;
    }
    .toolbar-personal select {
        border-radius: 10px;
    }
    /* ---------- Cards ---------- */
    .grid-personal {
        padding-top: 1rem;
        padding-bottom: 2.5rem;
    }
    /* Grid */
    .grid-personal-container {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 3.8rem 1.25rem;
        padding-top: 3.2rem;
        min-height: 480px;
    }
    @media (max-width: 575.98px) {
        .grid-personal-container {
            grid-template-columns: 1fr;
            gap: 3.5rem 1rem;
            padding-top: 2.8rem;
        }
    }
    @media (min-width: 1920px) {
        .grid-personal-container {
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 4rem 1.5rem;
        }
    }
    .personal-item {
        display: flex;
        flex-direction: column;
        height: 100%;
    }
    .p-card {
        border-radius: 12px;
        padding: 0 1.15rem 1.15rem;
        height: 100%;
        display: flex;
        flex-direction: column;
        transition: transform var(--transition-fast, 0.2s ease), box-shadow var(--transition-fast, 0.2s ease), border-color var(--transition-fast, 0.2s ease);
        overflow: visible;
        background: #ffffff;
        border: 1px solid rgba(29, 39, 72, 0.12);
    }
    .p-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 14px 28px -8px rgba(29, 39, 72, 0.15);
        border-color: var(--ait-primary, #CFAC4F);
    }
    /* Avatar flotante*/
    .p-avatar-row {
        display: flex;
        justify-content: center;
        margin-top: -46px;
        position: relative;
        z-index: 2;
    }
    .p-foto {
        position: relative;
        border-radius: 18px;
        overflow: hidden;
        width: 92px;
        height: 92px;
        background: #f1f3f9;
        box-shadow: 0 8px 18px -6px rgba(29, 39, 72, 0.25);
        border: 3px solid #ffffff;
    }
    .p-foto img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .p-body {
        padding-top: 0.75rem;
        flex: 1;
        display: flex;
        flex-direction: column;
        text-align: center;
    }
    /* Nombre y puesto */
    .p-nombre {
        font-weight: 700;
        font-size: 0.95rem;
        line-height: 1.35;
        height: 2.7em;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-overflow: ellipsis;
        word-break: break-word;
        margin-bottom: 1px;
        color: #2b2b2b;
    }
    .p-nombre i.bi-patch-check-fill {
        color: var(--ait-verde, #007C38);
        font-size: 0.85rem;
        display: inline-block;
        vertical-align: baseline;
        margin-left: 3px;
        flex-shrink: 0;
    }
    /* Puesto */
    .p-puesto {
        font-size: 0.78rem;
        line-height: 1.35;
        height: 4.05em;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-overflow: ellipsis;
        word-break: break-word;
        color: var(--text-muted, #505050);
        margin-bottom: 0.25rem;
    }
    /* Area */
    .p-area {
        font-size: 0.80rem;
        line-height: 1.35;
        height: 2.7em;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-overflow: ellipsis;
        word-break: break-word;
        color: var(--text-muted, #505050);
        margin-bottom: 0.25rem;
    }
    .p-divider {
        border-top: 1px solid rgba(0, 0, 0, 0.07);
        margin: 0.75rem 0;
    }
    .p-info {
        display: flex;
        flex-direction: column;
        gap: 0.45rem;
        text-align: left;
        font-size: 0.82rem;
        margin-bottom: 0px;
    }
    .p-info-row {
        display: flex;
        align-items: flex-start;
        gap: 0.5rem;
        min-width: 0;
    }
    .p-info-row i {
        width: 18px;
        text-align: center;
        color: var(--ait-primary, #CFAC4F);
        flex-shrink: 0;
        font-size: 1.1rem;
        margin-top: 1px;
    }
    .p-info-row .val {
        line-height: 1.35;
        color: #495057;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .p-info-email .val {
        font-size: 0.80rem;
        white-space: nowrap;
        height: 1.35em;
    }
    .p-info-oficina .val {
        font-size: 0.80rem;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        height: 4.05em;
        word-break: break-word;
    }
    .p-footer {
        margin-top: auto;
        padding-top: 0.75rem;
        display: flex;
        flex-direction: column;
        gap: 0.65rem;
    }
    .btn-interno {
        border-radius: 50px;
        border: 1px solid rgba(0, 0, 0, 0.1);
        background: rgba(var(--ait-secondary-rgb), 0.1);
        color: var(--ait-secondary, #000000);
        font-size: 0.82rem;
        font-weight: 600;
        padding: 0.42rem 0.95rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.4rem;
        text-decoration: none;
        transition: all 0.2s ease;
        width: 100%;
    }
    .btn-interno:hover {
        background: var(--ait-primary, #1d2748);
        border-color: var(--ait-primary, #1d2748);
        color: #ffffff;
    }
    .sin-resultados {
        display: none;
        text-align: center;
        padding: 4rem 1rem;
        color: var(--text-muted, #8C8A9E);
        grid-column: 1 / -1;
    }
    .sin-resultados i {
        font-size: 2.8rem;
        opacity: 0.5;
        margin-bottom: 0.75rem;
        display: block;
    }
    /* Modo Oscuro */
    body.dark-only .p-card {
        background: #262932;
        border-color: rgba(255, 255, 255, 0.1);
    }
    body.dark-only .p-foto {
        background: #1b1e24;
        border-color: #262932;
    }
    body.dark-only .p-nombre {
        color: #f4f5f8;
    }
    body.dark-only .p-puesto {
        color: #d0d2d6;
    }
    body.dark-only .p-area {
        color: #c2c7d2;
    }

    body.dark-only .p-info-row .val {
        color: #d0d2d6;
    }
    body.dark-only .p-divider {
        border-top-color: rgba(255, 255, 255, 0.1);
    }
    body.dark-only .btn-interno {
        background: rgba(255, 255, 255, 0.05);
        color: var(--ait-primary, #cfac4f);
        border-color: rgba(255, 255, 255, 0.12);
    }
    body.dark-only .btn-interno:hover {
        background: var(--ait-primary, #cfac4f);
        color: #1b1e24;
    }
    /* ---------- Skeleton Loading ---------- */
    .skeleton-block {
        background: linear-gradient(90deg, #e9ecef 25%, #f4f5f7 37%, #e9ecef 63%);
        background-size: 400% 100%;
        animation: skeleton-shine 1.4s ease infinite;
        border-radius: 6px;
        display: block;
    }
    @keyframes skeleton-shine {
        0% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }
    .p-card.skeleton-card {
        pointer-events: none;
    }
    .p-card.skeleton-card:hover {
        transform: none;
        box-shadow: 0 1px 2px rgba(0,0,0,0.04);
        border-color: rgba(29, 39, 72, 0.12);
    }
    .skeleton-photo {
        width: 100%;
        height: 100%;
        border-radius: 18px;
    }
    .skeleton-name {
        height: 0.95rem;
        width: 80%;
        margin: 0 auto 0.5rem;
    }
    .skeleton-puesto {
        height: 0.75rem;
        width: 60%;
        margin: 0 auto;
    }
    .skeleton-area {
        height: 0.75rem;
        width: 60%;
        margin: 0 auto;
    }

    .skeleton-info-line {
        height: 0.7rem;
        width: 100%;
    }
    .skeleton-info-line.short {
        width: 70%;
    }
    .skeleton-btn {
        height: 34px;
        width: 100%;
        border-radius: 50px;
    }
    body.dark-only .skeleton-block {
        background: linear-gradient(90deg, #2c303a 25%, #363b47 37%, #2c303a 63%);
        background-size: 400% 100%;
    }
</style>


@section('main_content')
    <!--(Breadcrumbs) -->
    <div class="container-fluid">
        <div class="page-title">
            <div class="row align-items-center">
                <div class="col-sm-6">
                    <h3 class="mb-0">Personal AIT</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="{{ route('inicio.index') }}">
                                <svg class="stroke-icon">
                                    <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-home') }}"></use>
                                </svg>
                            </a>
                        </li>
                        <li class="breadcrumb-item">Directorio</li>
                        <li class="breadcrumb-item active">Personal</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Buscador y Filtros -->
    <div class="container-fluid">
        <div class="card toolbar-personal p-3 shadow-sm border-0">
            <div class="row g-3 align-items-center">
                <!-- Buscador -->
                <div class="col-12 col-lg-11">
                    <div class="search-input-wrap">
                        <i class="bi bi-search"></i>
                        <input type="search" id="inputBusqueda" class="form-control" 
                            placeholder="Buscar por nombre, puesto, correo o área..." autocomplete="off" autocorrect="off" spellcheck="false">
                    </div>
                </div>
                <!-- Contador de resultados -->
                <div class="col-12 col-lg-1 text-lg-end text-center">
                    <span id="cantResultados"
                        class="badge rounded-pill bg-light text-dark fw-semibold px-3 py-2 border">0</span>
                </div>
            </div>
        </div>

        <!-- Paginación Superior -->
        <div class="d-flex justify-content-end">
            <nav aria-label="Paginación superior de personal" class="pagination-nav my-3">
                <ul class="pagination pagination-list pagination-secondary pagin-border-secondary gap-1 mb-0">
                    <!-- Se renderiza con Javascript -->
                </ul>
            </nav>
        </div>

        <!-- Grid de Tarjetas de Personal -->
        <div class="grid-personal">
            <div class="grid-personal-container" id="contenedorCards">
                <!-- Se renderiza con JavaScript -->
            </div>

            <!-- Mensaje sin resultados -->
            <div class="sin-resultados" id="noResults">
                <i class="bi bi-person-x"></i>
                <div class="fw-semibold fs-5 text-dark">Sin resultados</div>
                <div class="small">No encontramos personal que coincidan con los criterios de búsqueda.</div>
            </div>
        </div>

        <!-- Paginación Inferior -->
        <nav aria-label="Paginación inferior de personal" class="pagination-nav d-flex justify-content-center my-4">
            <ul class="pagination pagination-list pagination-secondary pagin-border-secondary gap-1">
                <!-- Se renderiza con JavaScript -->
            </ul>
        </nav>
    </div>
@endsection

@section('scripts')
    <script>
        const API_URL_PERSONAL = "{{ env('API_URL') }}";
        const CACHE_KEY_PERSONAL = 'intranet-personal';
        const CACHE_TIME_PERSONAL = 30 * 60 * 1000; // 30 minutos

        let PERSONAL = [];          
        let personal_filtros = []; // Registros filtrados
        let pagina_actual = 1;
        const tarjetas_x_pagina = 20; // Cantidad de tarjetas por página

        let contenedorCards, noResults, inputBusqueda, cantResultados;

        async function obtenerPersonal() {
            const cache_personal = localStorage.getItem(CACHE_KEY_PERSONAL);
            if (cache_personal) {
                try {
                    const { data_personal, expires_personal } = JSON.parse(cache_personal);
                    if (Date.now() < expires_personal && Array.isArray(data_personal) && data_personal.length > 0) {
                        return data_personal;
                    }
                    localStorage.removeItem(CACHE_KEY_PERSONAL);
                } catch (e) {
                    localStorage.removeItem(CACHE_KEY_PERSONAL);
                }
            }
            // Si no hay cache o expiro vuelve hacer la peticion al servidor
            try {
                const response_personal = await fetch(`${API_URL_PERSONAL}/intranet/personal/lista`);
                if (!response_personal.ok) {
                    throw new Error(`Error HTTP: ${response_personal.status}`);
                }
                const json_personal = await response_personal.json();
                const data_personal = json_personal.personal || json_personal;
                console.log('json_personal', json_personal);
                
                if (Array.isArray(data_personal)) {
                    //Guarda en localstorage con su tiempor de expiracion
                    localStorage.setItem(
                        CACHE_KEY_PERSONAL,
                        JSON.stringify({
                            data_personal: data_personal,
                            expires_personal: Date.now() + CACHE_TIME_PERSONAL
                        })
                    );
                    return data_personal;
                }
                return [];
            } catch (error) {
                console.error('Error al obtener personal:', error);
                return [];
            }
        }
        // Template HTML para cada tarjeta
        function plantillaTarjeta(personal) {
            const nombres = personal.nombres || "";
            const apellidos = (personal.ap_paterno ? personal.ap_paterno : "")  + " " + (personal.ap_materno? personal.ap_materno: "");
            const nombre_completo = (nombres + " " + apellidos).trim();
            const puesto = personal.puesto || "";
            const correo = personal.email_inst || "";
            const area = personal.area || "";
            const oficina = personal.oficina || "";
            const telefono = personal.numero_interno_asignado || "";
            let foto;
            if(personal.foto_perfil && !personal.foto_perfil.endsWith('/storage/')){
                foto = personal.foto_perfil;
            }
            else{
                foto = "{{ asset('img/perfil/sin_foto.png') }}";
            } 

            return `
            <div class="personal-item">
                <div class="card p-card shadow-sm">
                    <div class="p-avatar-row">
                        <div class="p-foto">
                            <img 
                                src="${foto}" 
                                alt="Foto de ${nombres}" 
                                loading="lazy"    
                            >
                        </div>
                    </div>
                    <div class="p-body">
                        <div class="p-nombre" title="${nombre_completo}">
                            <span>${nombre_completo}</span>
                        </div>
                        <div class="p-puesto" title="${puesto}">${puesto}</div>
                        <div class="p-area" title="${area}">${area}</div>

                        <div class="p-divider"></div>

                        <div class="p-info">
                            <div class="p-info-row p-info-email" title="${correo}">
                                <i class="bi bi-envelope-at"></i>
                                <span class="val">${correo || 'Sin correo institucional'}</span>
                            </div>
                            <div class="p-info-row p-info-oficina" title="${oficina}">
                                <i class="bi bi-house-door"></i>
                                <span class="val">${oficina || 'Sin oficina asignada'}</span>
                            </div>
                        </div>

                        <div class="p-footer">
                            <button class="btn-interno">
                                <i class="bi bi-telephone-fill"></i> ${telefono || 'S/T'} 
                            </button>
                        </div>
                    </div>
                </div>
            </div>`;
        }

        function plantillaTarjetaEsqueleto() {
            return `
            <div class="personal-item">
                <div class="card p-card skeleton-card" aria-hidden="true">
                    <div class="p-avatar-row">
                        <div class="p-foto">
                            <div class="skeleton-block skeleton-photo"></div>
                        </div>
                    </div>
                    <div class="p-body">
                        <div class="p-nombre">
                            <span class="skeleton-block skeleton-name"></span>
                        </div>
                        <div class="p-puesto">
                            <span class="skeleton-block skeleton-puesto"></span>
                        </div>
                        <div class="p-area">
                            <span class="skeleton-block skeleton-area"></span>
                        </div>
                        <div class="p-divider"></div>

                        <div class="p-info">
                            <div class="p-info-row p-info-email">
                                <span class="val w-100"><span class="skeleton-block skeleton-info-line"></span></span>
                            </div>
                            <div class="p-info-row p-info-oficina">
                                <span class="val w-100 d-flex flex-column gap-1">
                                    <span class="skeleton-block skeleton-info-line"></span>
                                    <span class="skeleton-block skeleton-info-line short"></span>
                                </span>
                            </div>
                        </div>

                        <div class="p-footer">
                            <span class="skeleton-block skeleton-btn"></span>
                        </div>
                    </div>
                </div>
            </div>`;
        }

        function renderizarEsqueletos(count = tarjetas_x_pagina) {
            contenedorCards.innerHTML = Array.from({ length: count }, plantillaTarjetaEsqueleto).join("");
            cantResultados.textContent = "...";
            noResults.style.display = "none";
            document.querySelectorAll(".pagination-nav").forEach((nav) => {
                nav.style.setProperty("display", "none", "important");
            });
        }

        /* Funcion para renderizar las tarjetas */
        function renderizarTarjetas() {
            const total = personal_filtros.length;
            const total_paginas = Math.ceil(total / tarjetas_x_pagina) || 1;
            if (pagina_actual > total_paginas) pagina_actual = total_paginas;
            if (pagina_actual < 1) pagina_actual = 1;
            const inicio = (pagina_actual - 1) * tarjetas_x_pagina;
            const elementosPagina = personal_filtros.slice(inicio, inicio + tarjetas_x_pagina);
            contenedorCards.innerHTML = elementosPagina.map(plantillaTarjeta).join("");
            cantResultados.textContent = `${total} de ${PERSONAL.length}`;
            noResults.style.display = total === 0 ? "block" : "none";

            document.querySelectorAll(".pagination-nav").forEach((nav) => {
                nav.style.setProperty("display", total > tarjetas_x_pagina ? "" : "none", "important");
            });

            renderizarPaginacion(total_paginas);
        }

        function renderizarPaginacion(total_paginas) {
            const paginationLists = document.querySelectorAll(".pagination-list");
            if (total_paginas <= 1) {
                paginationLists.forEach((list) => list.innerHTML = "");
                return;
            }
            let html = "";
            // Botón Anterior
            html += `
                <li class="page-item ${pagina_actual === 1 ? 'disabled' : ''}">
                    <a class="page-link" href="javascript:void(0)" onclick="irAPagina(${pagina_actual - 1})" aria-label="Anterior">
                        <span aria-hidden="true">&laquo;</span>
                    </a>
                </li>
            `;
            let estilos = "background: var(--ait-primary) !important; color:white !important;border-color:var(--ait-primary) !important; border-radius:10px; !important";
            // Páginas numeradas con elipsis
            for (let i = 1; i <= total_paginas; i++) {
                if (i === 1 || i === total_paginas || (i >= pagina_actual - 2 && i <= pagina_actual + 2)) {
                    html += `
                        <li class="page-item ${i === pagina_actual ? 'active' : ''}">
                            <a class="page-link" href="javascript:void(0)" onclick="irAPagina(${i})" style="${i === pagina_actual ? estilos : ''}">${i}</a>
                        </li>
                    `;
                } else if (i === pagina_actual - 3 || i === pagina_actual + 3) {
                    html += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
                }
            }
            // Botón Siguiente
            html += `
                <li class="page-item ${pagina_actual === total_paginas ? 'disabled' : ''}">
                    <a class="page-link" href="javascript:void(0)" onclick="irAPagina(${pagina_actual + 1})" aria-label="Siguiente">
                        <span aria-hidden="true">&raquo;</span>
                    </a>
                </li>
            `;
            paginationLists.forEach((list) => {
                list.innerHTML = html;
            });
        }
        function irAPagina(page) {
            pagina_actual = page;
            renderizarTarjetas();
        }

        function aplicarFiltros() {
            const q = inputBusqueda ? inputBusqueda.value.trim().toLowerCase() : "";
            personal_filtros = PERSONAL.filter((personal) => {
                const nombreCompleto = ((personal.nombres || "") + " " + (personal.ap_paterno || "") + " " + (personal.ap_materno || "")).toLowerCase();
                const puesto = (personal.puesto || "").toLowerCase();
                const correo = (personal.email_inst || "").toLowerCase();
                const area = (personal.area || "").toLowerCase();
                const oficina = (personal.oficina || "").toLowerCase();
                const telefono = (personal.numero_interno_asignado || "").toString().toLowerCase();

                const resultado_busqueda = !q ||
                    nombreCompleto.includes(q) ||
                    puesto.includes(q) ||
                    correo.includes(q) ||
                    area.includes(q) ||
                    oficina.includes(q) ||
                    telefono.includes(q);
                return resultado_busqueda;
            });
            pagina_actual = 1;
            renderizarTarjetas();
        }

        document.addEventListener("DOMContentLoaded", async () => {
            contenedorCards = document.getElementById("contenedorCards");
            noResults = document.getElementById("noResults");
            inputBusqueda = document.getElementById("inputBusqueda");
            cantResultados = document.getElementById("cantResultados");

            renderizarEsqueletos(tarjetas_x_pagina);
            // Cargar datos de la API o LocalStorage
            const data = await obtenerPersonal();
            if (data && data.length > 0) {
                PERSONAL = data;
            }
            aplicarFiltros();
            // Escucha eventos de búsqueda en vivo
            if (inputBusqueda) {
                inputBusqueda.addEventListener("input", aplicarFiltros);
            }
        });
    </script>
@endsection
