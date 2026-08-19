<?php

use Livewire\Component;

new class extends Component {
    public $personal = [];
    public $data = [];

    public function mount()
    {
        //now()->addMinutes(10)
        try {
            $this->personal = Cache::remember('personal_ait', 15, function () {
                $response = Http::get('http://127.0.0.1:8005/api/personal/lista');
                return $response->successful() ? $response->json() : [];
            });
        } catch (\Throwable $th) {
            $this->personal = [];
        }

        try {
            $this->data = Cache::remember('personal_ait_data', 15, function () {
                $response = Http::get('http://127.0.0.1:8005/api/personal/organigrama');
                return $response->successful() ? $response->json() : [];
            });
        } catch (\Throwable $th) {
            $this->data = [];
        }
        $this->data_agit = $this->data['data_agit'] ?? [];
        $this->data_arit = $this->data['data_arit'] ?? [];
    }
};
?>

<div id="personal-app">
    {{-- componente organigrama --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        {{-- Buscador --}}
        <div class="flex-grow-1" style="max-width: 420px;" id="buscador">
            <div class="input-group search-google rounded-pill shadow-sm overflow-hidden"
                style="border: 1px solid var(--ait-primary); background-color: white;">
                <input class="form-control border-0 shadow-none ms-2" type="search" id="buscador-personal"
                    placeholder="Buscar personal...">
                <button class="text-white rounded-pill px-4 m-1" type="button"
                    style="background-color: var(--ait-primary);">
                    <i class="fa fa-search"></i>
                </button>
            </div>
        </div>
        {{-- Fin Buscador --}}

        {{-- Switcher de vista --}}
        <div class="view-switcher">
            <button class="view-btn active" id="listaBtn">
                <i class="fa fa-users"></i>
                Lista
            </button>
            <button class="view-btn" id="organigramaBtn">
                <i class="fa fa-sitemap"></i>
                Organigrama
            </button>
        </div>

        <style>
            .view-switcher {
                display: flex;
                background: #f1f5f9;
                padding: 4px;
                border-radius: 12px;
                gap: 4px;
            }

            .view-btn {
                border: none;
                background: transparent;
                color: #64748b;
                padding: 10px 18px;
                border-radius: 10px;
                font-size: 14px;
                font-weight: 600;
                cursor: pointer;
                display: flex;
                align-items: center;
                gap: 8px;
                transition: all .25s ease;
            }

            .view-btn:hover {
                background: #e2e8f0;
                color: #334155;
            }

            .view-btn.active {
                background: var(--ait-primary);
                color: white;
                box-shadow: 0 4px 10px rgba(0, 0, 0, .15);
            }

            #vista-organigrama {
                min-height: 500px;
                background: #ffffff;
                border-radius: 1rem;
                padding: 20px;
            }
        </style>

        <nav>
            <ul class="pagination pagination-dark pagin-border-dark gap-2 mb-0" id="paginacion-top"></ul>
        </nav>
    </div>

    {{-- Vista de lista --}}
    <div id="vista-lista">
        <div class="container-fluid personal-wrapper mb-4">
            <div class="personal-grid">
                <div class="personal-wrapper-grid">
                    <div class="row g-4" id="personal-grid-contenido"></div>
                </div>
            </div>
        </div>

        <div class="card p-3" id="paginacion-lista">
            <div class="d-flex justify-content-end align-items-center">
                <nav>
                    <ul class="pagination pagination-dark pagin-border-dark gap-2 mb-0" id="paginacion-bottom"></ul>
                </nav>
            </div>
        </div>
    </div>
    {{-- Fin Vista de lista --}}

    {{-- Vista de organigrama --}}
    <div id="vista-organigrama" style="display: none;">
        <div style="display: flex; justify-content: space-between; align-items: center;">
        </div>
        <!-- ESTILOS DE TREANT LIB -->
        <link rel="stylesheet" href="{{ asset('css/estilos-treant.css') }}">

        <style>
            #kt_modal_orga .modal-content {
                position: relative;
                background-color: white;
                overflow: hidden;
            }

            #kt_modal_orga .modal-content::before {
                content: "";
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;

                background-image: url('{{ asset('assets/imagenes/logos/Logo_AIT_2026_2.png') }}');
                background-size: 50%;
                background-position: center;
                background-repeat: no-repeat;
                opacity: 0.1;
                z-index: 0;
                pointer-events: none;
            }

            #kt_modal_orga .modal-header,
            #kt_modal_orga .modal-body,
            #kt_modal_orga .modal-footer {
                position: relative;
                z-index: 1;
            }
        </style>

        <!-- Modal -->
        <div class="modal fade" tabindex="-1" id="kt_modal_orga">
            <div class="modal-dialog modal-dialog-scrollable modal-xl modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Personal del Área</h5>
                        <button class="btn-close py-0" type="button" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>

                    <div class="modal-body" id="kt_modal_orga_body">
                        <p>Modal body text goes here.</p>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Lienzo del organigrama -->
        <div id="mi-organigrama"></div>
        <!-- Librerías JS  -->
        <script src="{{ asset('js/raphael.min.js') }}"></script>
        <script src="{{ asset('js/Treant.min.js') }}"></script>

    </div>
    {{-- Fin Vista de organigrama --}}

    @script
        <script>
            // Este bloque corre cada vez que el componente se monta,
            // ya sea carga inicial o vía wire:navigate. Livewire lo garantiza.
            const personas = @json($personal['personal'] ?? []);
            const porPagina = 12;
            let paginaActual = 1;
            let textoBusqueda = '';

            const root = document.getElementById('personal-app');
            const contenedorGrid = root.querySelector('#personal-grid-contenido');
            const inputBuscador = root.querySelector('#buscador-personal');
            const paginacionTop = root.querySelector('#paginacion-top');
            const paginacionBottom = root.querySelector('#paginacion-bottom');

            function filtrar() {
                if (!textoBusqueda.trim()) return personas;
                const q = textoBusqueda.toLowerCase();
                return personas.filter(p => {
                    const texto =
                        `${p.ap_paterno} ${p.ap_materno} ${p.nombres} ${p.puesto} ${p.area} ${p.oficina} ${p.email_inst}`
                        .toLowerCase();
                    return texto.includes(q);
                });
            }

            function tarjetaHTML(persona) {
                return `
                <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-3">
                    <div class="card h-100 border-0 shadow-sm text-center d-flex flex-column"
                        style="border-radius: 12px; background-color: #fff; border: 1px solid #eef2f6; transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;"
                        onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 12px 25px rgba(0,0,0,0.08)'"
                        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 6px rgba(0,0,0,0.05)'">

                        <div class="p-4 d-flex flex-column flex-grow-1 align-items-center">

                            <div class="position-relative mt-2 mb-3">
                                <div style="background: #fff; border-radius: 50%; padding: 4px; box-shadow: 0 4px 10px rgba(0,0,0,0.08);">
                                    <img class="rounded-circle"
                                        src="https://intranet.ait.gob.bo/media/fotos/Rodney_Arnaldo_Goitia_S%C3%A1nchez___3358962.jpg"
                                        alt="Perfil" style="width: 90px; height: 90px; object-fit: cover;">
                                </div>
                                <span class="position-absolute bottom-0 end-0 rounded-circle border border-2 border-white"
                                    style="width: 16px; height: 16px; background-color: #10b981; right: 6px !important; bottom: 6px !important;"></span>
                            </div>

                            <h5 class="mb-1 fw-bold text-uppercase w-100" style="font-size: 1.05rem; color: var(--ait-navy)">
                                ${persona.ap_paterno ?? ''} ${persona.ap_materno ?? ''} ${persona.nombres ?? ''}
                            </h5>
                            <p class="mb-3 text-uppercase w-100" style="font-size: 0.70rem; line-height: 1.3; color: var(--ait-primary);">
                                ${persona.puesto ?? ''}
                            </p>

                            <div class="mb-3 w-100 d-flex justify-content-center gap-2">
                                <span class="badge rounded-pill text-dark" style="background: #f1f5f9; border: 1px solid #e2e8f0; font-weight: 500; padding: 6px 12px;">
                                    <i class="bi bi-telephone-fill me-1" style="color: var(--ait-primary);"></i> 31030
                                    <span style="font-weight: normal; color: #64748b; margin-left: 4px;">Interno</span>
                                </span>
                            </div>

                            <div class="text-center mt-auto w-100" style="font-size: 0.85rem; color: #6c757d;">
                                <div class="mb-2 text-truncate w-100" title="${persona.email_inst ?? 'Sin datos...'}">
                                    <i class="bi bi-envelope-fill me-1"></i>
                                    <span>${persona.email_inst ?? 'Sin datos...'}</span>
                                </div>
                                <div class="d-flex flex-column align-items-center">
                                    <div class="mb-1">
                                        <i class="bi bi-house-door-fill me-1"></i>
                                        <span style="font-size: 0.80rem;">${persona.oficina ?? ''}</span>
                                    </div>
                                    <span class="badge bg-light text-secondary border mt-1" style="font-size: 0.75rem; white-space: normal;">${persona.area ?? ''}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>`;
            }

            function botonPagina(numero, texto, activo, deshabilitado) {
                return `
                <li class="page-item ${activo ? 'active' : ''} ${deshabilitado ? 'disabled' : ''}">
                    <a class="page-link rounded-circle" href="#!" data-pagina="${numero}">${texto}</a>
                </li>`;
            }

            function renderPaginacion(contenedor, totalPaginas) {
                let html = botonPagina(paginaActual - 1, '&laquo;', false, paginaActual === 1);
                for (let p = 1; p <= totalPaginas; p++) {
                    html += botonPagina(p, p, p === paginaActual, false);
                }
                html += botonPagina(paginaActual + 1, '&raquo;', false, paginaActual === totalPaginas);
                contenedor.innerHTML = html;

                contenedor.querySelectorAll('a[data-pagina]').forEach(link => {
                    link.addEventListener('click', function(e) {
                        e.preventDefault();
                        const nuevaPagina = parseInt(this.dataset.pagina, 10);
                        if (nuevaPagina >= 1 && nuevaPagina <= totalPaginas) {
                            paginaActual = nuevaPagina;
                            render();
                        }
                    });
                });
            }

            function render() {
                const filtradas = filtrar();
                const totalPaginas = Math.max(1, Math.ceil(filtradas.length / porPagina));
                if (paginaActual > totalPaginas) paginaActual = totalPaginas;

                const inicio = (paginaActual - 1) * porPagina;
                const pagina = filtradas.slice(inicio, inicio + porPagina);

                contenedorGrid.innerHTML = pagina.length ?
                    pagina.map(tarjetaHTML).join('') :
                    `<div class="col-12 text-center py-5"><p class="text-muted">No se encontraron resultados.</p></div>`;

                renderPaginacion(paginacionTop, totalPaginas);
                renderPaginacion(paginacionBottom, totalPaginas);
            }

            let debounceTimer;
            inputBuscador.addEventListener('input', function() {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(() => {
                    textoBusqueda = this.value;
                    paginaActual = 1;
                    render();
                }, 200);
            });

            render();
        </script>
    @endscript

    @script
        <script>
            const data_areas_agit = @json($this->data_agit);
            const data_areas_arit = @json($this->data_arit);

            function obtenerNombreAgit(id, nombrePorDefecto) {
                const area = data_areas_agit['AGIT'].find(a => a.id === id);
                return area ? area.descripcion : nombrePorDefecto;
            }

            function obtenerNombreArit(id, nombrePorDefecto) {
                const area = data_areas_arit['ARIT'].find(a => a.id === id);
                return area ? area.descripcion : nombrePorDefecto;
            }
            /* Configuración de Treant */
            var config = {
                container: "#mi-organigrama",
                // ANIMACIÓN al dibujar el grafico
                animateOnInit: false, // true para que los nodos aparezcan con efecto
                animation: {
                    nodeAnimation: "easeOutBounce", // Tipos: easeOutBounce, easeIn, easeOut
                    nodeSpeed: 1000, // Velocidad en milisegundos (700 = casi un segundo)
                    connectorsAnimation: "bounce", // Animación de las líneas
                    connectorsSpeed: 1000
                },
                //ORIENTACIÓN
                rootOrientation: "NORTH",
                //SEPARACION ENTRE NODOS
                //siblingSeparation:25,

                // CONFIGURACIÓN DE LAS LÍNEAS
                connectors: {
                    // type: 'curve' (curvas), 'bCurve' (curvas suaves), 'step' (escalones angulares), 'straight' (rectas)
                    type: 'step',
                    style: {
                        stroke: '#bdc3c7', // Color de la línea
                        'stroke-width': 2, // Grosor de la línea
                        //'stroke-linejoin' : 'miter',
                        'stroke-dasharray': '', // Puedes usar '- ' para líneas punteadas
                        //'arrow-end': 'classic-wide-long' // Poner flecha al final (elimínalo si no quieres flechas)
                    }
                },
                // La clase CSS base que se le aplicará a todo
                node: {
                    HTMLclass: 'node',
                }
            };
            //NODOS
            var direccion_ejecutiva = {
                HTMLclass: 'nodo-gigante', //estilos del nodo
                text: {
                    name: obtenerNombreAgit(1, "Sin Area"),
                    //title: "Dirección Ejecutiva General",
                    //desc: "Responsable principal"
                },
                //image: "https://cdn-icons-png.flaticon.com/512/149/149071.png" 
                HTMLclass: "nodo-gold"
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
                HTMLclass: "nodo-gold"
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
                HTMLclass: "nodo-gold"
            };

            //BOLQUE IZQUIERDA
            var subdireccion_planificacion_desarrollo = {
                parent: nodo_fantasma_continuacion,
                text: {
                    name: obtenerNombreAgit(5, "Sin Area")
                },
                HTMLclass: "nodo-gold"
            }

            var gerencia_administrativa_financiera = {
                parent: nodo_fantasma_continuacion,
                text: {
                    name: obtenerNombreAgit(3, "Sin Area")
                },
                HTMLclass: "nodo-gold"
            }

            var gerencia_recursos_judiciales = {
                parent: nodo_fantasma_continuacion,
                text: {
                    name: obtenerNombreAgit(4, "Sin Area")
                },
                HTMLclass: "nodo-gold"
            }

            //BLOQUE DERECHA
            var subdireccion_recursos_jerarquicos = {
                parent: nodo_fantasma_continuacion,
                text: {
                    name: obtenerNombreAgit(6, "Sin Area")
                },
                HTMLclass: "nodo-gold"
            }
            var secretaria_tecnica_srj = {
                parent: subdireccion_recursos_jerarquicos,
                text: {
                    name: obtenerNombreAgit(14, "Sin Area")
                },
                HTMLclass: "nodo-gold"
            }
            var secretaria_juridica_srj = {
                parent: subdireccion_recursos_jerarquicos,
                text: {
                    name: obtenerNombreAgit(15, "Sin Area")
                },
                HTMLclass: "nodo-gold"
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
                HTMLclass: "nodo-gold"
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
                }
            };
            //Dirección Ejecutiva Regional Cochabamba
            var direccion_ejecutiva_regional_cochabamba = {
                parent: nodoFantasmaCentro3,
                text: {
                    name: obtenerNombreArit(16, "Sin Area")
                }
            };
            //Dirección Ejecutiva Regional La Paz
            var direccion_ejecutiva_regional_la_paz = {
                parent: nodoFantasmaCentro3,
                text: {
                    name: obtenerNombreArit(22, "Sin Area")
                }
            };
            //Dirección Ejecutiva Regional Santa Cruz
            var direccion_ejecutiva_regional_santa_cruz = {
                parent: nodoFantasmaCentro3,
                text: {
                    name: obtenerNombreArit(28, "Sin Area")
                }
            };

            var subdireccion_tributaria_regional_chu = {
                parent: direccion_ejecutiva_regional_chuquisaca,
                text: {
                    name: obtenerNombreArit(9, "Sin Area")
                },
            }
            var subdireccion_tributaria_regional_cochabamba = {
                parent: direccion_ejecutiva_regional_cochabamba,
                text: {
                    name: obtenerNombreArit(17, "Sin Area")
                }
            }
            var subdireccion_tributaria_regional_la_paz = {
                parent: direccion_ejecutiva_regional_la_paz,
                text: {
                    //id_area_jefe = 22
                    name: obtenerNombreArit(23, "Sin Area")
                }
            }
            var subdireccion_tributaria_regional_santa_cruz = {
                parent: direccion_ejecutiva_regional_santa_cruz,
                text: {
                    //id_area_jefe = 28
                    name: obtenerNombreArit(30, "Sin Area")
                }
            }


            //Secretaría Jurídica CHUQUISACA
            var secretaria_juridica_chuquisaca = {
                parent: subdireccion_tributaria_regional_chu,
                text: {
                    name: obtenerNombreArit(10, "Sin Area")
                }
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
                }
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
                }
            }
            //Secretaría Jurídica COCHABAMBA
            var secretaria_juridica_cochabamba = {
                parent: subdireccion_tributaria_regional_cochabamba,
                text: {
                    //id_area_jefe = 17
                    name: obtenerNombreArit(19, "Sin Area")
                }
            }
            //Secretaría tecnica COCHABAMBA
            var secretaria_tecnica_cochabamba = {
                parent: subdireccion_tributaria_regional_cochabamba,
                text: {
                    //id_area_jefe = 17
                    name: obtenerNombreArit(18, "Sin Area")
                }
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
                }
            }
            //Secretaría Jurídica LA PAZ
            var secretaria_juridica_la_paz = {
                parent: subdireccion_tributaria_regional_la_paz,
                text: {
                    //id_area_jefe = 23
                    name: obtenerNombreArit(25, "Sin Area")
                }
            }
            //Secretaría tecnica LA PAZ
            var secretaria_tecnica_la_paz = {
                parent: subdireccion_tributaria_regional_la_paz,
                text: {
                    //id_area_jefe = 23
                    name: obtenerNombreArit(24, "Sin Area")
                }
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
                }
            }
            //Secretaría Jurídica LA PAZ
            var secretaria_juridica_santa_cruz = {
                parent: subdireccion_tributaria_regional_santa_cruz,
                text: {
                    //id_area_jefe = 30
                    name: obtenerNombreArit(32, "Sin Area")
                }
            }
            //Secretaría tecnica LA PAZ
            var secretaria_tecnica_santa_cruz = {
                parent: subdireccion_tributaria_regional_santa_cruz,
                text: {
                    //id_area_jefe = 30
                    name: obtenerNombreArit(31, "Sin Area")
                }
            }

            //Responsable Departamental Potosi
            var responsable_departamenta_potosi = {
                parent: secretaria_camara_chuquisaca,
                text: {
                    //id_area_jefe = 8
                    name: obtenerNombreArit(11, "Sin Area")
                }
            }
            //Responsable Departamental Tarija
            var responsable_departamenta_tarija = {
                parent: secretaria_camara_cochabamba,
                text: {
                    //id_area_jefe = 20
                    name: obtenerNombreArit(21, "Sin Area")
                }
            }

            //Responsable Departamental Oruro
            var responsable_departamenta_oruro = {
                parent: secretaria_camara_la_paz,
                text: {
                    //id_area_jefe = 26
                    name: obtenerNombreArit(27, "Sin Area")
                }
            }
            //Oficina Local El Alto
            var oficina_local_alto = {
                parent: secretaria_camara_la_paz,
                text: {
                    //id_area_jefe = 26
                    name: obtenerNombreArit(29, "Sin Area")
                }
            }
            //Responsable Departamental Pando
            var responsable_departamenta_pando = {
                parent: secretaria_camara_santa_cruz,
                text: {
                    //id_area_jefe = 33
                    name: obtenerNombreArit(35, "Sin Area")
                }
            }
            //Responsable Departamental Beni
            var responsable_departamenta_beni = {
                parent: secretaria_camara_santa_cruz,
                text: {
                    //id_area_jefe = 33
                    name: obtenerNombreArit(34, "Sin Area")
                }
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
                secretaria_juridica_chuquisaca,
                nodo_fantasma_chuquisaca,
                secretaria_camara_chuquisaca,
                responsable_departamenta_potosi,

                subdireccion_tributaria_regional_cochabamba, //Subdirección Tributaria Regional COCHABAMBA
                nodo_fantasma_cochabamba,
                secretaria_camara_cochabamba,
                secretaria_juridica_cochabamba,
                secretaria_tecnica_cochabamba,
                responsable_departamenta_tarija,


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

            // new Treant(estructura);

            //Etiquetas
            document.getElementById('mi-organigrama').insertAdjacentHTML('beforeend',
                `<div class="etiqueta_agit">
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
            document.getElementById('mi-organigrama').addEventListener('click', function(e) {
                var caja = e.target.closest('.node');
                if (!caja) return;

                var nombreArea = caja.querySelector('.node-name') ? caja.querySelector(
                    '.node-name').innerText : 'Sin Nombre';
                var area = data_areas_agit['AGIT'].find(a => a.descripcion === nombreArea);
                // });
                if (!area) {
                    area = data_areas_arit['ARIT'].find(a => a.descripcion === nombreArea);
                }
                var personalHtml = '';
                if (area && area.personal && area.personal.length > 0) {
                    //=== Superior o Ejecutivo
                    var superiores = area.personal.filter(p => p.tipo_jerarquia ===
                        'Superior' || p.tipo_jerarquia === 'Ejecutivo');
                    var equipo = area.personal.filter(p => p.tipo_jerarquia !== 'Superior' && p
                        .tipo_jerarquia !== 'Ejecutivo');

                    function renderTarjeta(personal) {
                        var tieneFoto = personal.foto && !personal.foto.endsWith('/');
                        var nombres = personal.nombres || 'Sin Nombres';
                        var ap_paterno = personal.ap_paterno || 'Sin Paterno';
                        var ap_materno = personal.ap_materno || 'Sin Materno';
                        var apellido = (ap_paterno + ' ' + ap_materno).trim();
                        var cargo = personal.cargo || 'Sin cargo';
                        var puesto = personal.puesto || 'Sin puesto';
                        var nro_item = personal.nro_item || '';

                        var avatarHtml = '';
                        if (tieneFoto) {
                            avatarHtml =
                                `<img src="${personal.foto}" alt="${nombres} ${apellido}">`;
                        } else {
                            avatarHtml =
                                `<img src="https://img.magnific.com/vector-premium/icono-perfil-avatar-predeterminado-imagen-usuario-redes-sociales-icono-avatar-gris-silueta-perfil-blanco-ilustracion-vectorial_561158-3383.jpg?semt=ais_hybrid&w=740&q=80" alt="${nombres} ${apellido}">`;
                        }

                        return `
                                        <div class="tarjeta-organigrama"> 
                                            <div class="avatar-organigrama"> 
                                                ${avatarHtml}
                                            </div>
                                            <div class="info-box">
                                                <div class="nombre">${nombres}</div>
                                                <div class="apellido">${apellido}</div>
                                                <div class="puesto">${puesto}</div>
                                                <div class="cargo">${cargo}</div>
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

            let organigramaGenerado = false;
            const root2 = document.getElementById('personal-app');
            const listaBtn = root2.querySelector('#listaBtn');
            const organigramaBtn = root2.querySelector('#organigramaBtn');
            const vistaLista = root2.querySelector('#vista-lista');
            const vistaOrganigrama = root2.querySelector('#vista-organigrama');
            const paginacionLista = root2.querySelector('#paginacion-lista');

            const buscador = root2.querySelector('#buscador');
            const paginacionTop = root2.querySelector('#paginacion-top');

            listaBtn.addEventListener('click', function() {
                listaBtn.classList.add('active');
                organigramaBtn.classList.remove('active');
                vistaLista.style.display = 'block';
                vistaOrganigrama.style.display = 'none';
                paginacionLista.style.display = 'block';
                buscador.style.display = 'block';
                paginacionTop.style.display = 'flex';
            });
            organigramaBtn.addEventListener('click', function() {
                organigramaBtn.classList.add('active');
                listaBtn.classList.remove('active');
                vistaLista.style.display = 'none';
                vistaOrganigrama.style.display = 'block';
                paginacionLista.style.display = 'none';
                buscador.style.display = 'none';
                paginacionTop.style.display = 'none';
                if (!organigramaGenerado) {
                    new Treant(estructura);
                    organigramaGenerado = true;
                }
            });
        </script>
    @endscript
