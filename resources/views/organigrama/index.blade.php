@extends('layouts.master')

@section('title', 'Nombre de tu Página')

@section('css')
@endsection

@section('main_content')
    <!-- ESTILOS DE LA LIBRERIA TREANT LIB -->
    <style>
        .Treant {
            position: relative;
            overflow: hidden;
            padding: 0 !important;
        }

        .Treant>.node,
        .Treant>.pseudo {
            position: absolute;
            /* display: block; */
            visibility: hidden;
        }

        .Treant.Treant-loaded .node,
        .Treant.Treant-loaded .pseudo {
            visibility: visible;
        }

        .Treant>.pseudo {
            width: 0;
            height: 0;
            border: none;
            padding: 0;
        }

        .Treant .collapse-switch {
            width: 3px;
            height: 3px;
            display: block;
            border: 1px solid black;
            position: absolute;
            top: 1px;
            right: 1px;
            cursor: pointer;
        }

        .Treant .collapsed .collapse-switch {
            background-color: #868DEE;
        }

        .Treant>.node img {
            border: none;
            float: left;
        }
    </style>

    <style>
        #mi-organigrama {
            width: 100%;
            max-height: 95vh;
            overflow: auto;
            margin: 20px auto;
            zoom: 0.80;
        }

        /* Scrollbar para organigrama */
        #mi-organigrama::-webkit-scrollbar {
            width: 7px;
            height: 7px;
        }

        #mi-organigrama::-webkit-scrollbar-track {
            background: transparent;
        }

        #mi-organigrama::-webkit-scrollbar-thumb {
            background: rgba(0, 0, 0, 0.2);
            border-radius: 4px;
        }

        body.dark-only #mi-organigrama::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
        }

        /* Estilo para todos los nodos*/
        #mi-organigrama .node {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 6px 8px;
            border-radius: 12px;
            background-color: #ffffff;
            color: #1f2937;
            border: 1.5px solid var(--ait-primary, #1D2748);
            width: 195px;
            min-height: 70px;
            text-align: center;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease, background-color 0.25s ease;
        }

        #mi-organigrama .node:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
            border-color: var(--ait-primary, #1D2748);
        }

        /* Estilos del nodo texto */
        #mi-organigrama .node-name {
            font-size: 0.75rem;
            font-weight: 600;
            margin: 0;
            justify-content: center;
            font-style: normal;
            align-items: center;
            color: #1f2937;
            line-height: 1.35;
        }

        /* Imágenes dentro del nodo */
        #mi-organigrama .node img {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            margin-bottom: 5px;
            border: 2px solid #bdc3c7;
        }

        #mi-organigrama .nodo-superior {
            background-color: #ffffff;
        }

        #mi-organigrama .nodo-inferior {
            background-color: #53a11b;
        }

        #mi-organigrama .etiqueta_agit {
            position: absolute;
            top: 20px;
            left: 70px;
            font-size: 13px;
            font-weight: 700;
            color: #1f2937;
            background-color: rgba(255, 255, 255, 0.95);
            border: 2px solid var(--ait-primary, #1D2748);
            z-index: 10;
            pointer-events: none;
            border-radius: 8px;
            padding: 10px 16px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            backdrop-filter: blur(4px);
        }

        #mi-organigrama .etiqueta_agit p {
            margin: 0;
            font-size: 12px;
            font-weight: 600;
            color: var(--ait-secondary, #CFAC4F);
            text-align: center;
        }

        #mi-organigrama .etiqueta_arit {
            position: absolute;
            top: 350px;
            left: 70px;
            font-size: 13px;
            font-weight: 700;
            color: #1f2937;
            background-color: rgba(255, 255, 255, 0.95);
            border: 2px solid var(--ait-primary, #1D2748);
            z-index: 10;
            pointer-events: none;
            border-radius: 8px;
            padding: 10px 16px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            backdrop-filter: blur(4px);
        }

        #mi-organigrama .etiqueta_arit p {
            margin: 0;
            font-size: 12px;
            font-weight: 600;
            color: var(--ait-secondary, #CFAC4F);
            text-align: center;
        }

        #mi-organigrama .nodo-fantasma-centrear {
            width: 70px;
        }

        /* Líneas conectoras SVG Treant */
        #mi-organigrama svg path {
            stroke-width: 0.06rem;
            shape-rendering: crispEdges !important;
            transition: stroke 0.3s ease;
        }

        /* Estilos del modal */
        #kt_modal_orga .modal-content {
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            transition: background-color 0.3s ease, border-color 0.3s ease;
        }

        #kt_modal_orga .modal-header {
            padding: 1.25rem 1.75rem;
        }

        #kt_modal_orga .modal-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: #1b2a4a;
        }

        #kt_modal_orga_body .nivel-superior {
            display: flex;
            justify-content: center;
            margin-bottom: 10px;
        }

        #kt_modal_orga_body .tarjeta {
            position: relative;
            width: 200px;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding-top: 42px;
            transition: all .25s ease;
        }

        #kt_modal_orga_body .avatar {
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            z-index: 10;
            width: 90px;
            height: 90px;
            overflow: hidden;
            border-radius: 16px;
            background: #ffffff;
            border: 3px solid #ffffff;
            box-shadow:
                0 4px 12px rgba(0, 0, 0, .14),
                0 1px 3px rgba(207, 172, 79, .15);
            transition: all .25s ease;
        }

        #kt_modal_orga_body .avatar img {
            width: 100%;
            height: 100%;
            display: block;
            object-fit: cover;
            object-position: center 30%;
        }

        #kt_modal_orga_body .info-box {
            width: 100%;
            background: #ffffff;
            border: 1px solid rgba(99, 98, 98, 0.2);
            border-radius: 16px;
            padding: 54px 10px 12px;
            text-align: center;
            position: relative;
            transition: all .25s ease;
        }

        #kt_modal_orga_body .info-box .nombre,
        #kt_modal_orga_body .info-box .apellido {
            font-size: 13px;
            font-weight: 700;
            color: #1e293b;
            line-height: 1.25;
            letter-spacing: .2px;
        }

        #kt_modal_orga_body .info-box .nombre {
            margin-bottom: 1px;
        }

        #kt_modal_orga_body .info-box .apellido {
            margin-bottom: 6px;
        }

        #kt_modal_orga_body .info-box .puesto {
            margin-top: 3px;
            font-size: 11.5px;
            font-weight: 600;
            color: var(--ait-primary, #1D2748);
            line-height: 1.3;
        }

        #kt_modal_orga_body .info-box .cargo {
            border-top: 1px solid #edf2f7;
            padding-top: 6px;
            margin-top: 6px;
            font-size: 11.5px;
            font-weight: 600;
            color: #64748b;
            line-height: 1.3;
        }

        #kt_modal_orga_body .tarjeta:hover {
            transform: translateY(-4px);
        }

        #kt_modal_orga_body .tarjeta:hover .avatar {
            transform: translateX(-50%) scale(1.04);
            box-shadow:
                0 8px 20px rgba(0, 0, 0, .22),
                0 2px 6px rgba(207, 172, 79, .3);
        }

        #kt_modal_orga_body .tarjeta:hover .info-box {
            box-shadow: 0 8px 22px rgba(0, 0, 0, .12);
            border-color: var(--ait-secondary, #CFAC4F);
        }

        @media (max-width:768px) {
            #kt_modal_orga_body .tarjeta {
                width: 180px;
                padding-top: 38px;
            }

            #kt_modal_orga_body .avatar {
                width: 80px;
                height: 80px;
            }

            #kt_modal_orga_body .info-box {
                padding-top: 48px;
            }
        }

        #kt_modal_orga_body .fila-equipo {
            display: flex;
            justify-content: center;
            gap: 25px;
            flex-wrap: wrap;
            margin-bottom: 35px;
        }

        /* Línea conectora horizontal debajo de superior*/
        #kt_modal_orga_body .conector {
            width: 100%;
            border-bottom: 1px solid #cbd5e1;
            margin: 25px 0 45px 0;
        }

        @media (max-width: 700px) {
            #kt_modal_orga_body .conector {
                width: 80%;
            }
        }

        #kt_modal_orga .modal-dialog {
            max-width: 92%;
            width: 1140px;
        }

        @media (max-width: 768px) {
            #kt_modal_orga .modal-dialog {
                max-width: 96%;
                margin: 0.5rem auto;
            }
        }

        #btnGuardar {
            padding: 10px 20px;
            background-color: #cdaa4f;
            border: none;
            border-radius: 5px;
            color: white;
        }

        #btnGuardar:hover {
            background-color: #cdaa4f;
            transform: translateY(-2px);
        }

        /* Modo Oscuro */
        body.dark-only #mi-organigrama .node {
            background-color: #262932;
            border-color: rgba(207, 172, 79, 0.75);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.35);
        }

        body.dark-only #mi-organigrama .node:hover {
            background-color: #2c303b;
            border-color: var(--ait-secondary, #CFAC4F);
            box-shadow: 0 10px 22px rgba(0, 0, 0, 0.55), 0 0 12px rgba(207, 172, 79, 0.25);
        }

        body.dark-only #mi-organigrama .node-name {
            color: #f3f4f6;
        }

        body.dark-only #mi-organigrama .nodo-superior {
            background-color: #262932;
            color: #f3f4f6 !important;
        }

        /* Líneas del organigrama en modo oscuro */
        body.dark-only #mi-organigrama svg path {
            stroke: #9ba3af !important;
        }

        body.dark-only #mi-organigrama svg path[fill]:not([fill="none"]) {
            fill: #9ba3af !important;
            stroke: #9ba3af !important;
        }

        /* Etiquetas flotantes en modo oscuro */
        body.dark-only #mi-organigrama .etiqueta_agit,
        body.dark-only #mi-organigrama .etiqueta_arit {
            background-color: #262932 !important;
            color: #f3f4f6 !important;
            border-color: var(--ait-secondary, #CFAC4F) !important;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.45) !important;
        }

        body.dark-only #mi-organigrama .etiqueta_agit p,
        body.dark-only #mi-organigrama .etiqueta_arit p {
            color: var(--ait-primary, #CFAC4F) !important;
        }

        /* Modales en modo oscuro */
        body.dark-only #kt_modal_orga .modal-content {
            background-color: #1e222b !important;
            border: 1px solid rgba(255, 255, 255, 0.12) !important;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.6) !important;
        }

        body.dark-only #kt_modal_orga .modal-header {
            background-color: #1e222b !important;
            border-bottom-color: rgba(255, 255, 255, 0.08) !important;
        }

        body.dark-only #kt_modal_orga .modal-title {
            color: #f8fafc !important;
        }

        body.dark-only #kt_modal_orga .btn-close {
            filter: invert(1) grayscale(100%) brightness(200%);
        }

        body.dark-only #kt_modal_orga .modal-footer {
            background-color: #1e222b !important;
            border-top-color: rgba(255, 255, 255, 0.08) !important;
        }

        /* Tarjetas dentro del modal en modo oscuro */
        body.dark-only #kt_modal_orga_body .avatar {
            background: #1b1e24 !important;
            border: 3px solid #262932 !important;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.45) !important;
        }

        body.dark-only #kt_modal_orga_body .info-box {
            background: #262932 !important;
            border: 1px solid rgba(255, 255, 255, 0.09) !important;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.3) !important;
        }

        body.dark-only #kt_modal_orga_body .info-box .nombre {
            color: #f8fafc !important;
        }

        body.dark-only #kt_modal_orga_body .info-box .apellido {
            color: #f1f5f9 !important;
        }

        body.dark-only #kt_modal_orga_body .info-box .puesto {
            color: var(--ait-primary, #CFAC4F) !important;
        }

        body.dark-only #kt_modal_orga_body .info-box .cargo {
            border-top-color: rgba(255, 255, 255, 0.08) !important;
            color: #94a3b8 !important;
        }

        body.dark-only #kt_modal_orga_body .tarjeta:hover .avatar {
            border-color: var(--ait-secondary, #CFAC4F) !important;
            box-shadow: 0 10px 22px rgba(0, 0, 0, 0.55), 0 0 10px rgba(207, 172, 79, 0.25) !important;
        }

        body.dark-only #kt_modal_orga_body .tarjeta:hover .info-box {
            border-color: var(--ait-primary, #CFAC4F) !important;
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.45) !important;
        }

        body.dark-only #kt_modal_orga_body .conector {
            border-bottom: 1px solid rgba(255, 255, 255, 0.15) !important;
        }

        body.dark-only #kt_modal_orga_body .text-muted {
            color: #94a3b8 !important;
        }
    </style>
    <!-- (Breadcrumbs) -->
    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-sm-6">
                    <h3>Organigrama AIT</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('inicio.index') }}">
                                <svg class="stroke-icon">
                                    <use href="{{ asset('assets/svg/icon-sprite.svg#stroke-home') }}"></use>
                                </svg>
                            </a>
                        </li>
                        <li class="breadcrumb-item">Inicio</li>
                        <li class="breadcrumb-item active">Organigrama</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row">
            <!-- Lienzo del organigrama -->
            <div id="mi-organigrama"></div>
        </div>
    </div>

    <div class="modal fade" id="kt_modal_orga" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content shadow-lg border-0">
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold" id="exampleModalLabel">Área</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body p-4" id="kt_modal_orga_body">
                    <p>Cargando ...</p>
                </div>

                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-primary px-4" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <script>
        (function($) {
            "use strict";
            $('[data-bs-toggle="tooltip"]').tooltip();
        })(jQuery);
    </script>

    <script src="{{ asset('js/raphael.min.js') }}"></script>
    <script src="{{ asset('js/Treant.min.js') }}"></script>

    <script>
        const API_URL_ORGANIGRAMA = "{{ env('API_URL') }}";
        const CACHE_KEY_ORGANIGRAMA = 'intranet-organigrama';
        const CACHE_TIME_ORGANIGRAMA = 10 * 60 * 1000;

        let data_areas_agit = {};
        let data_areas_arit = {};

        async function obtenerDataOrganigrama() {
            const cache_organigrama = localStorage.getItem(CACHE_KEY_ORGANIGRAMA);
            if (cache_organigrama) {
                try {
                    const {
                        data_organigrama,
                        expires_organigrama
                    } = JSON.parse(cache_organigrama);
                    if (Date.now() < expires_organigrama && data_organigrama && (data_organigrama.data_agit ||
                            data_organigrama.data_arit)) {
                        return data_organigrama;
                    }
                    localStorage.removeItem(CACHE_KEY_ORGANIGRAMA);
                } catch (e) {
                    localStorage.removeItem(CACHE_KEY_ORGANIGRAMA);
                }
            }
            // Si no hay cache o expiro vuelve hacer la peticion al servidor
            try {
                const response_organigrama = await fetch(`${API_URL_ORGANIGRAMA}/intranet/personal/organigrama`);
                if (!response_organigrama.ok) {
                    throw new Error(`Error HTTP: ${response_organigrama.status}`);
                }
                const json_organigrama = await response_organigrama.json();
                if (json_organigrama && (json_organigrama.data_agit || json_organigrama.data_arit)) {
                    // Guarda en localstorage con su tiempo de expiracion
                    localStorage.setItem(
                        CACHE_KEY_ORGANIGRAMA,
                        JSON.stringify({
                            data_organigrama: json_organigrama,
                            expires_organigrama: Date.now() + CACHE_TIME_ORGANIGRAMA
                        })
                    );
                    return json_organigrama;
                }
                return null;
            } catch (error) {
                console.error('Error al obtener personal:', error);
                return null;
            }
        }

        function obtenerNombreAgit(id, nombrePorDefecto) {
            const lista = data_areas_agit ? data_areas_agit['AGIT'] : null;
            if (Array.isArray(lista)) {
                const area = lista.find(a => a.id === id);
                return area ? area.descripcion : nombrePorDefecto;
            }
            return nombrePorDefecto;
        }

        function obtenerNombreArit(id, nombrePorDefecto) {
            const lista = data_areas_arit ? data_areas_arit['ARIT'] : null;
            if (Array.isArray(lista)) {
                const area = lista.find(a => a.id === id);
                return area ? area.descripcion : nombrePorDefecto;
            }
            return nombrePorDefecto;
        }

        async function inicializarOrganigrama() {
            const data = await obtenerDataOrganigrama();
            if (data) {
                data_areas_agit = data.data_agit || {};
                data_areas_arit = data.data_arit || {};
            }

            // Configuracion de Treant 
            var config = {
                container: "#mi-organigrama",
                animateOnInit: false, // Animacion al cargar el organigrama
                animation: {
                    nodeAnimation: "easeOutBounce", // Tipo de animacion
                    nodeSpeed: 1000, // velocidad de animacion
                    connectorsAnimation: "bounce", // Animación de las líneas
                    connectorsSpeed: 1000
                },
                //Orientacion
                rootOrientation: "NORTH",
                //Separacion entre nodos
                //siblingSeparation:25,

                // CONFIGURACIÓN DE LAS LÍNEAS
                connectors: {
                    // type: 'curve' (curvas), 'bCurve' (curvas suaves), 'step' (escalones angulares), 'straight' (rectas)
                    type: 'step',
                    style: {
                        stroke: '#333', //stroke: '#bdc3c7', // Color de la línea
                        'stroke-width': 1.1, // Grosor de la línea
                        //'stroke-linejoin' : 'miter',
                        'stroke-dasharray': '',
                        //'arrow-end': 'classic-wide-long' // coloca una flecha al final
                    }
                },
                // Clase css que se aplicara al nodo
                node: {
                    HTMLclass: 'node',
                }
            };

            //NODOS
            var direccion_ejecutiva = {
                text: {
                    name: obtenerNombreAgit(1, "Sin Area"),
                    //title: "Dirección Ejecutiva General",
                    //desc: "Responsable principal"
                },
                HTMLid: 1,
                //image: "https://cdn-icons-png.flaticon.com/512/149/149071.png" 
                HTMLclass: "nodo-superior"
            };

            //Nodos Fantasma
            var nodoFantasma = {
                parent: direccion_ejecutiva,
                pseudo: true
            };

            //MEDIO
            var nodo_fantasma_medio = {
                parent: direccion_ejecutiva,
                pseudo: true
            }
            var unidad_auditoria_interna = {
                parent: nodo_fantasma_medio,
                text: {
                    name: obtenerNombreAgit(13, "Sin Area")
                },
                HTMLclass: "nodo-superior",
                HTMLid: 13,
            }
            var nodo_fantasma_continuacion = {
                parent: nodo_fantasma_medio,
                pseudo: true
            };
            var unidad_transparencia = {
                parent: nodo_fantasma_medio,
                text: {
                    name: obtenerNombreAgit(12, "Sin Area")
                },
                HTMLclass: "nodo-superior",
                HTMLid: 12,
            };

            //BOLQUE IZQUIERDA
            var subdireccion_planificacion_desarrollo = {
                parent: nodo_fantasma_continuacion,
                text: {
                    name: obtenerNombreAgit(5, "Sin Area")
                },
                HTMLclass: "nodo-superior",
                HTMLid: 5,
            }

            var gerencia_administrativa_financiera = {
                parent: nodo_fantasma_continuacion,
                text: {
                    name: obtenerNombreAgit(3, "Sin Area")
                },
                HTMLclass: "nodo-superior",
                HTMLid: 3,
            }

            var gerencia_recursos_judiciales = {
                parent: nodo_fantasma_continuacion,
                text: {
                    name: obtenerNombreAgit(4, "Sin Area")
                },
                HTMLclass: "nodo-superior",
                HTMLid: 4,
            }


            //BLOQUE DERECHA
            var subdireccion_recursos_jerarquicos = {
                parent: nodo_fantasma_continuacion,
                text: {
                    name: obtenerNombreAgit(6, "Sin Area")
                },
                HTMLclass: "nodo-superior",
                HTMLid: 6,
            }
            var secretaria_tecnica_srj = {
                parent: subdireccion_recursos_jerarquicos,
                text: {
                    name: obtenerNombreAgit(14, "Sin Area")
                },
                HTMLclass: "nodo-superior",
                HTMLid: 14,
            }
            var secretaria_juridica_srj = {
                parent: subdireccion_recursos_jerarquicos,
                text: {
                    name: obtenerNombreAgit(15, "Sin Area")
                },
                HTMLclass: "nodo-superior",
                HTMLid: 15,
            }
            //SECRETARIA CAMARA 
            var nodo_fantasma_sc = {
                parent: nodo_fantasma_continuacion,
                pseudo: true
            }
            var secretaria_camara_srj = {
                parent: nodo_fantasma_sc,
                text: {
                    name: obtenerNombreAgit(2, "Sin Area")
                },
                HTMLclass: "nodo-superior",
                HTMLid: 2,
            }
            // Nodo empate el lado derecho
            var nodo_relleno_derecha = {
                parent: nodo_fantasma_continuacion,
                pseudo: true,
                HTMLclass: "nodo-fantasma-centrear",
            };

            //CENTRO
            // Primer nodo fantasma
            var nodoFantasmaCentro = {
                parent: nodo_fantasma_continuacion,
                pseudo: true
            };

            // Segundo nodo fantasma
            var nodoFantasmaCentro2 = {
                parent: nodoFantasmaCentro,
                pseudo: true
            };

            // Tercer nodo fantasma
            var nodoFantasmaCentro3 = {
                parent: nodoFantasmaCentro2,
                pseudo: true
            };

            //Dirección Ejecutiva Regional Chuquisaca
            var direccion_ejecutiva_regional_chuquisaca = {
                parent: nodoFantasmaCentro3,
                text: {
                    name: obtenerNombreArit(7, "Sin Area")
                },
                HTMLclass: "nodo-transaparente",
                HTMLid: 7,


            };
            //Dirección Ejecutiva Regional Cochabamba
            var direccion_ejecutiva_regional_cochabamba = {
                parent: nodoFantasmaCentro3,
                text: {
                    name: obtenerNombreArit(16, "Sin Area")
                },
                HTMLid: 16,
            };
            //Dirección Ejecutiva Regional La Paz
            var direccion_ejecutiva_regional_la_paz = {
                parent: nodoFantasmaCentro3,
                text: {
                    name: obtenerNombreArit(22, "Sin Area")
                },
                HTMLid: 22,
            };
            //Dirección Ejecutiva Regional Santa Cruz
            var direccion_ejecutiva_regional_santa_cruz = {
                parent: nodoFantasmaCentro3,
                text: {
                    name: obtenerNombreArit(28, "Sin Area")
                },
                HTMLid: 28,
            };

            var subdireccion_tributaria_regional_chu = {
                parent: direccion_ejecutiva_regional_chuquisaca,
                text: {
                    name: obtenerNombreArit(9, "Sin Area")
                },
                HTMLid: 9,
            }
            var subdireccion_tributaria_regional_cochabamba = {
                parent: direccion_ejecutiva_regional_cochabamba,
                text: {
                    name: obtenerNombreArit(17, "Sin Area")
                },
                HTMLid: 17,
            }
            var subdireccion_tributaria_regional_la_paz = {
                parent: direccion_ejecutiva_regional_la_paz,
                text: {
                    //id_area_jefe = 22
                    name: obtenerNombreArit(23, "Sin Area")
                },
                HTMLid: 23,
            }
            var subdireccion_tributaria_regional_santa_cruz = {
                parent: direccion_ejecutiva_regional_santa_cruz,
                text: {
                    //id_area_jefe = 28
                    name: obtenerNombreArit(30, "Sin Area")
                },
                HTMLid: 30,
            }


            //Secretaría Jurídica CHUQUISACA
            var nodo_fantasma_secretaria_juridica_chuquisaca = {
                parent: direccion_ejecutiva_regional_chuquisaca,
                pseudo: true
            }


            var secretaria_juridica_chuquisaca = {
                parent: nodo_fantasma_secretaria_juridica_chuquisaca,
                text: {
                    name: obtenerNombreArit(10, "Sin Area")
                },
                HTMLid: 10,
            }
            //Secretaría de Cámara CHUQUISACA
            var nodo_fantasma_chuquisaca = {
                parent: direccion_ejecutiva_regional_chuquisaca,
                pseudo: true
            }
            var secretaria_camara_chuquisaca = {
                parent: nodo_fantasma_chuquisaca,
                text: {
                    name: obtenerNombreArit(8, "Sin Area")
                },
                HTMLid: 8,
            }

            //Secretaría camara COCHABAMBA
            var nodo_fantasma_cochabamba = {
                parent: direccion_ejecutiva_regional_cochabamba,
                pseudo: true,
            }
            var secretaria_camara_cochabamba = {
                parent: nodo_fantasma_cochabamba,
                text: {
                    //id_area_jefe = 16
                    name: obtenerNombreArit(20, "Sin Area")
                },
                HTMLid: 20,
            }
            //Secretaría Jurídica COCHABAMBA
            var nodo_fantasma_secretaria_juridica_tecnica_cochabamba = {
                parent: direccion_ejecutiva_regional_cochabamba,
                pseudo: true
            }

            var secretaria_juridica_cochabamba = {
                parent: nodo_fantasma_secretaria_juridica_tecnica_cochabamba,
                text: {
                    //id_area_jefe = 17
                    name: obtenerNombreArit(19, "Sin Area")
                },
                HTMLid: 19,
            }
            //Secretaría tecnica COCHABAMBA
            var secretaria_tecnica_cochabamba = {
                parent: nodo_fantasma_secretaria_juridica_tecnica_cochabamba,
                text: {
                    //id_area_jefe = 17
                    name: obtenerNombreArit(18, "Sin Area")
                },
                HTMLid: 18,
            }


            //Secretaría camara LA PAZ
            var nodo_fantasma_la_paz = {
                parent: direccion_ejecutiva_regional_la_paz,
                pseudo: true,
            }
            var secretaria_camara_la_paz = {
                parent: nodo_fantasma_la_paz,
                text: {
                    //id_area_jefe = 22
                    name: obtenerNombreArit(26, "Sin Area")
                },
                HTMLid: 26,
            }
            //Secretaría Jurídica LA PAZ
            var secretaria_juridica_la_paz = {
                parent: subdireccion_tributaria_regional_la_paz,
                text: {
                    //id_area_jefe = 23
                    name: obtenerNombreArit(25, "Sin Area")
                },
                HTMLid: 25,
            }
            //Secretaría tecnica LA PAZ
            var secretaria_tecnica_la_paz = {
                parent: subdireccion_tributaria_regional_la_paz,
                text: {
                    //id_area_jefe = 23
                    name: obtenerNombreArit(24, "Sin Area")
                },
                HTMLid: 24,
            }


            //Secretaría camara SANTA CRUZ
            var nodo_fantasma_santa_cruz = {
                parent: direccion_ejecutiva_regional_santa_cruz,
                pseudo: true,
            }
            var secretaria_camara_santa_cruz = {
                parent: nodo_fantasma_santa_cruz,
                text: {
                    //id_area_jefe = 28
                    name: obtenerNombreArit(33, "Sin Area")
                },
                HTMLid: 33,
            }
            //Secretaría Jurídica LA PAZ
            var secretaria_juridica_santa_cruz = {
                parent: subdireccion_tributaria_regional_santa_cruz,
                text: {
                    //id_area_jefe = 30
                    name: obtenerNombreArit(32, "Sin Area")
                },
                HTMLid: 32,
            }
            //Secretaría tecnica LA PAZ
            var secretaria_tecnica_santa_cruz = {
                parent: subdireccion_tributaria_regional_santa_cruz,
                text: {
                    //id_area_jefe = 30
                    name: obtenerNombreArit(31, "Sin Area")
                },
                HTMLid: 31,
            }

            //Responsable Departamental Potosi
            var responsable_departamenta_potosi = {
                parent: secretaria_camara_chuquisaca,
                text: {
                    //id_area_jefe = 8
                    name: obtenerNombreArit(11, "Sin Area")
                },
                HTMLid: 11,
                //  Agregar atributos HTML al elemento del nodo  
            }
            //Responsable Departamental Tarija
            var responsable_departamenta_tarija = {
                parent: secretaria_camara_cochabamba,
                text: {
                    //id_area_jefe = 20
                    name: obtenerNombreArit(21, "Sin Area")
                },
                HTMLid: 21,
            }

            //Responsable Departamental Oruro
            var responsable_departamenta_oruro = {
                parent: secretaria_camara_la_paz,
                text: {
                    //id_area_jefe = 26
                    name: obtenerNombreArit(27, "Sin Area")
                },
                HTMLid: 27,
            }
            //Oficina Local El Alto
            var oficina_local_alto = {
                parent: secretaria_camara_la_paz,
                text: {
                    //id_area_jefe = 26
                    name: obtenerNombreArit(29, "Sin Area")
                },
                HTMLid: 29,
            }
            //Responsable Departamental Pando
            var responsable_departamenta_pando = {
                parent: secretaria_camara_santa_cruz,
                text: {
                    //id_area_jefe = 33
                    name: obtenerNombreArit(35, "Sin Area")
                },
                HTMLid: 35,
            }
            //Responsable Departamental Beni
            var responsable_departamenta_beni = {
                parent: secretaria_camara_santa_cruz,
                text: {
                    //id_area_jefe = 33
                    name: obtenerNombreArit(34, "Sin Area")
                },
                HTMLid: 34,
            }

            //Carga el arbol 
            var estructura = [
                config,
                direccion_ejecutiva,
                nodo_fantasma_medio,
                unidad_auditoria_interna,
                nodo_fantasma_continuacion,
                unidad_transparencia,
                //IZQUIERDA    
                subdireccion_planificacion_desarrollo,
                gerencia_administrativa_financiera,
                gerencia_recursos_judiciales,

                //CENTRO
                nodoFantasmaCentro,
                nodoFantasmaCentro2,
                nodoFantasmaCentro3,
                direccion_ejecutiva_regional_chuquisaca,
                direccion_ejecutiva_regional_cochabamba,
                direccion_ejecutiva_regional_la_paz,
                direccion_ejecutiva_regional_santa_cruz,

                subdireccion_tributaria_regional_chu, //Subdirección Tributaria Regional CHUQUISACA
                nodo_fantasma_secretaria_juridica_chuquisaca,
                secretaria_juridica_chuquisaca,
                nodo_fantasma_chuquisaca,
                secretaria_camara_chuquisaca,
                responsable_departamenta_potosi,

                subdireccion_tributaria_regional_cochabamba, //Subdirección Tributaria Regional COCHABAMBA
                nodo_fantasma_secretaria_juridica_tecnica_cochabamba,
                nodo_fantasma_cochabamba,
                secretaria_juridica_cochabamba,
                secretaria_camara_cochabamba,
                responsable_departamenta_tarija,
                secretaria_tecnica_cochabamba,


                subdireccion_tributaria_regional_la_paz, //Subdirección Tributaria Regional LA PAZ
                nodo_fantasma_la_paz,
                secretaria_camara_la_paz,
                secretaria_juridica_la_paz,
                secretaria_tecnica_la_paz,
                responsable_departamenta_oruro,
                oficina_local_alto,


                subdireccion_tributaria_regional_santa_cruz, //Subdirección Tributaria Regional SANTA CRUZ
                nodo_fantasma_santa_cruz,
                secretaria_camara_santa_cruz,
                secretaria_juridica_santa_cruz,
                secretaria_tecnica_santa_cruz,
                responsable_departamenta_pando,
                responsable_departamenta_beni,

                //DERECHA
                subdireccion_recursos_jerarquicos,
                secretaria_tecnica_srj,
                secretaria_juridica_srj,
                nodo_fantasma_sc,
                secretaria_camara_srj,
                nodo_relleno_derecha,
            ];

            function filtrarNodosSinArea(nodos) {
                let nodosOcultos = new Set();
                let buscarHijos = true;

                while (buscarHijos) {
                    buscarHijos = false;
                    for (let i = 0; i < nodos.length; i++) {
                        let nodo = nodos[i];

                        if (!nodo || nodo.container) continue;

                        let esSinArea = nodo.text && nodo.text.name === "Sin Area";
                        let esHijoDeOculto = nodo.parent && nodosOcultos.has(nodo.parent);

                        if (!nodosOcultos.has(nodo) && (esSinArea || esHijoDeOculto)) {
                            nodosOcultos.add(nodo);
                            buscarHijos = true;
                        }
                    }
                }

                return nodos.filter(nodo => !nodosOcultos.has(nodo));
            }

            estructura = filtrarNodosSinArea(estructura);
            new Treant(estructura);

            //Etiquetas
            document.getElementById('mi-organigrama').insertAdjacentHTML('beforeend', `
            <div class="etiqueta_agit">
                Autoridad General de Impugnación Tributaria (AGIT)
                <p>
                    Atención de RECURSOS JERARQUICOS
                </p>
            </div>

            <div class="etiqueta_arit">
                Autoridad Regional de Impugnación Tributaria (ARIT)
                <p>
                    Atención de RECURSOS DE ALZADA
                </p>
            </div>
        `);

            //Modal
            setTimeout(function() {
                var cajas = document.querySelectorAll('.node');
                cajas.forEach(function(caja) {
                    caja.addEventListener('click', function() {
                        var nombreArea = this.querySelector('.node-name') ? this.querySelector(
                            '.node-name').innerText : 'Sin Nombre';
                        var area = null;
                        const idArea = parseInt(this.id, 10);
                        if (data_areas_agit && Array.isArray(data_areas_agit['AGIT'])) {
                            for (var i = 0; i < data_areas_agit['AGIT'].length; i++) {
                                var elemento = data_areas_agit['AGIT'][i];
                                var descripcion = elemento.descripcion.trim().replace(/\s+/g,
                                    ' ');
                                var nombre = nombreArea.trim().replace(/\s+/g, ' ');
                                if (descripcion === nombre && parseInt(elemento.id, 10) ===
                                    idArea) {
                                    area = elemento;
                                    break;
                                }
                            }
                        }

                        if (!area && data_areas_arit && Array.isArray(data_areas_arit[
                                'ARIT'])) {
                            for (var i = 0; i < data_areas_arit['ARIT'].length; i++) {
                                var elemento = data_areas_arit['ARIT'][i];
                                var descripcion = elemento.descripcion.trim().replace(/\s+/g,
                                    ' ');
                                var nombre = nombreArea.trim().replace(/\s+/g, ' ');
                                if (descripcion === nombre && parseInt(elemento.id, 10) ===
                                    idArea) {
                                    area = elemento;
                                    break;
                                }
                            }
                        }
                        var personalHtml = '';
                        if (area && area.personal && area.personal.length > 0) {
                            //Superior o Ejecutivo
                            var superiores = area.personal.filter(p => p.tipo_jerarquia ===
                                'Superior' || p.tipo_jerarquia === 'Ejecutivo');
                            var equipo = area.personal.filter(p => p.tipo_jerarquia !==
                                'Superior' && p
                                .tipo_jerarquia !== 'Ejecutivo');

                            function renderTarjeta(personal) {
                                console.log("xd_personal: ", personal);
                                var tieneFoto = personal.foto && !personal.foto.endsWith('/');

                                var nombres = personal.nombres || '';
                                var ap_paterno = personal.ap_paterno || '';
                                var ap_materno = personal.ap_materno || '';
                                var apellido = (ap_paterno + ' ' + ap_materno).trim();
                                var cargo = personal.cargo || 'Sin datos...';
                                var interno = personal.id_persona || 0;

                                var puesto = personal.puesto || 'Sin datos...';
                                var nro_item = personal.nro_item || '';

                                var avatarHtml = '';
                                if (tieneFoto) {
                                    avatarHtml =
                                        `<img src="${personal.foto}" alt="${nombres} ${apellido}">`;
                                } else {
                                    avatarHtml =
                                        `<img src="{{ asset('img/perfil/sin_foto.png') }}" alt="${nombres} ${apellido}">`;
                                }

                                return `
                            <div class="tarjeta"> 
                                <div class="avatar"> 
                                    ${avatarHtml}
                                </div>
                                <div class="info-box">
                                    <div class="nombre">${nombres}</div>
                                    <div class="apellido">${apellido}</div>
                                    <div class="puesto">${puesto}</div>
                                    <div class="cargo"><i class="bi bi-telephone-fill me-2"></i>${interno}</div>
                            
                                </div>
                            </div>`;
                            }

                            if (superiores.length > 0) {
                                personalHtml += '<div class="nivel-superior">';
                                superiores.forEach(function(personal) {
                                    personalHtml += renderTarjeta(personal);
                                });
                                personalHtml += '</div>';
                            }

                            if (superiores.length > 0 && equipo.length > 0) {
                                personalHtml += '<div class="conector"></div>';
                            }

                            if (equipo.length > 0) {
                                personalHtml += '<div class="equipo"><div class="fila-equipo">';
                                equipo.forEach(function(personal) {
                                    personalHtml += renderTarjeta(personal);
                                });
                                personalHtml += '</div></div>';
                            }
                        } else {
                            personalHtml =
                                '<div class="text-center text-muted py-5">No hay personal registrado en esta área.</div>';
                        }

                        var modalElement = document.getElementById('kt_modal_orga');
                        var modalTitle = modalElement.querySelector('.modal-title');
                        var modalBody = document.getElementById('kt_modal_orga_body');

                        modalTitle.innerText = nombreArea;
                        modalBody.innerHTML = personalHtml;

                        var bsModal = bootstrap.Modal.getOrCreateInstance(modalElement);
                        bsModal.show();
                    });
                });
            }, 500);
        }
        document.addEventListener('DOMContentLoaded', inicializarOrganigrama);
    </script>
@endsection
