<?php

use Livewire\Component;

new class extends Component {
    public $data_agit = [];
    public $data_arit = [];

    public function mount()
    {
        
    }
};
?>

<div>
       {{-- Vista de organigrama --}}
    <div id="vista-organigrama" style="display: none;">
        <div style="display: flex; justify-content: space-between; align-items: center;">
        </div>
        <!-- ESTILOS DE TREANT LIB -->
        <link rel="stylesheet" href="{{ asset('css/estilos-treant.css') }}">
 
        <style>
            /* --- LA MEJOR FORMA: Marca de agua profesional en el Modal --- */
            #kt_modal_orga .modal-content {
                position: relative;
                background-color: white;
                /* Fondo base del modal */
                overflow: hidden;
                /* Para que la imagen respete los bordes redondeados */
            }

            /* Creamos una capa invisible solo para la imagen de fondo */
            #kt_modal_orga .modal-content::before {
                content: "";
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;

                /* Tu logo */
                background-image: url('{{ asset('assets/imagenes/logos/Logo_AIT_2026_2.png') }}');
                background-size: 50%;
                /* 50% para que el logo quede centrado y no gigante (puedes ajustarlo) */
                background-position: center;
                background-repeat: no-repeat;
                opacity: 0.1;
                /* Transparencia exacta: 0.08 es muy sutil y elegante */
                z-index: 0;
                /* Lo empuja al fondo absoluto */
                pointer-events: none;
                /* Hace que el ratón lo "traspase" y no estorbe */
            }

            /* Aseguramos que el contenido real flote por encima del logo */
            #kt_modal_orga .modal-header,
            #kt_modal_orga .modal-body,
            #kt_modal_orga .modal-footer {
                position: relative;
                z-index: 1;
            }
        </style>

        <!-- Modal -->



        <!-- Lienzo del organigrama -->
        <div id="mi-organigrama"></div>

        <!-- Librerías JS de Treant -->
        <script src="{{ asset('js/raphael.min.js') }}"></script>
        <script src="{{ asset('js/Treant.min.js') }}"></script>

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

            // Solo renderizamos Treant cuando el usuario activa la vista
            let organigramaGenerado = false;
            document.addEventListener('mostrar-organigrama', function () {
                if (!organigramaGenerado) {
                    new Treant(estructura);
                    organigramaGenerado = true;
                }
            });
            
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

                        var bsModal = new bootstrap.Modal(modalElement);
                        bsModal.show();
            });
        </script>
        @endscript

    </div>
    {{-- Fin Vista de organigrama --}}
</div>