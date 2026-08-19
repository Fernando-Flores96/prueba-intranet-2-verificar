@extends('layouts.master')

@section('title', 'Nombre de tu Página')

@section('css')
    <!-- Aquí puedes agregar estilos CSS específicos SOLO para esta página (Opcional) -->
    <!-- Ejemplo: <link rel="stylesheet" href="{{ asset('assets/css/mi-estilo.css') }}"> -->
@endsection

@section('main_content')
    <!-- ============================================== -->
    <!-- 1. Título de la Página y Migas de Pan (Breadcrumbs) -->
    <!-- ============================================== -->
    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-sm-6">
                    <h3>Título de tu Página</h3>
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
                        <li class="breadcrumb-item">Módulo</li>
                        <li class="breadcrumb-item active">Página Actual</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- ============================================== -->
    <!-- 2. Contenido Principal de tu Página -->
    <!-- ============================================== -->
    <!-- Container-fluid starts-->
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Título de tu Tarjeta</h5>
                    </div>
                    <div class="card-body">
                        <p>Aquí va todo el contenido de tu página (tablas, formularios, gráficas, etc).</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Container-fluid Ends-->
    <style>
        .skeleton {
            background-color: #e9ecef;
            border-radius: 4px;
        }

        .skeleton-img {
            width: 82px;
            height: 82px;
            border-radius: 16px;
            margin-top: -40px;
        }

        .skeleton-phone {
            height: 32px;
            border-radius: 20px;
        }
    </style>


    <div class="card personal-card skeleton-card w-25" aria-hidden="true">
        <!-- Foto -->
        <div class="d-flex justify-content-center">
            <div class="skeleton skeleton-img"></div>
        </div>
        <div class="card-body">
            <!-- Nombre -->
            <div class="placeholder-glow text-center mb-3">
                <span class="placeholder col-12 skeleton"></span>
            </div>

            <!-- Cargo -->
            <div class="placeholder-glow text-center mb-4">
                <span class="placeholder col-12 skeleton"></span>
            </div>

            <hr>

            <!-- Correo -->
            <div class="placeholder-glow mb-2">
                <span class="placeholder col-12 skeleton"></span>
            </div>

            <!-- Oficina -->
            <div class="placeholder-glow mb-4">
                <span class="placeholder col-12 skeleton"></span>
                <span class="placeholder col-12 skeleton"></span>
            </div>

            <!-- Teléfono -->
            <div class="placeholder-glow">
                <span class="placeholder col-12 skeleton skeleton-phone"></span>
            </div>

        </div>
    </div>


    <div class="card w-25" aria-hidden="true">
        <img src="..." class="card-img-top" alt="...">
        <div class="card-body">
            <h5 class="card-title placeholder-glow">
                <span class="placeholder col-6"></span>
            </h5>
            <p class="card-text placeholder-glow">
                <span class="placeholder col-7"></span>
                <span class="placeholder col-4"></span>
                <span class="placeholder col-4"></span>
                <span class="placeholder col-6"></span>
                <span class="placeholder col-8"></span>
            </p>
            <a class="btn btn-primary disabled placeholder col-6" aria-disabled="true"></a>
        </div>
    </div>






    {{-- SKELETON AUNI --}}

        <!-- (Breadcrumbs) -->
    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-sm-6">
                    <h3>Archivo Único de Normativa Interna</h3>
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
                        <li class="breadcrumb-item active">AUNI</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- Contenedor Principal-->
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Título de tu Tarjeta</h5>
                    </div>
                    <div class="card-body">
                        <p>Aquí va todo el contenido de tu página (tablas, formularios, gráficas, etc).</p>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <style>
    .skeleton-block {
        background: linear-gradient(
            90deg,
            #e9ecef 25%,
            #f4f5f7 37%,
            #e9ecef 63%
        );
        background-size: 400% 100%;
        animation: skeleton-shine 1.4s ease infinite;
        border-radius: 6px;
        display: block;
        height: 10px;
    }

    @keyframes skeleton-shine {
        0% {
            background-position: 100% 50%;
        }

        100% {
            background-position: 0% 50%;
        }
    }

    /* Dark mode */
    body.dark-only .skeleton-block {
        background: linear-gradient(
            90deg,
            #2c303a 25%,
            #363b47 37%,
            #2c303a 63%
        );

        background-size: 400% 100%;
    }
</style>


<div class="container-fluid bg-light py-4 overflow-auto">
    <!-- DIRECCIÓN EJECUTIVA                              -->
    <div class="d-flex justify-content-center mb-2">
        <div class="card shadow-sm border rounded-3"
             style="width: 180px;">
            <div class="card-body text-center py-3">
                <div class="d-flex flex-column align-items-center gap-2">
                    <span class="skeleton-block" style="width: 100%;"></span>
                    <span class="skeleton-block" style="width: 100%;"></span>
                </div>
            </div>
        </div>
    </div>
    <!-- ================================================= -->
    <!-- UNIDADES                                          -->
    <!-- ================================================= -->
    <div class="d-flex justify-content-center gap-4 mb-2">
        <!-- Auditoría -->
        <div class="card shadow-sm border rounded-3"
             style="width: 160px;">
            <div class="card-body text-center py-3">
                <div class="d-flex flex-column align-items-center gap-2">
                    <span class="skeleton-block" style="width: 100%;"></span>
                    <span class="skeleton-block" style="width: 100%;"></span>

                </div>

            </div>

        </div>


        <!-- Transparencia -->
        <div class="card shadow-sm border rounded-3"
             style="width: 160px;">

            <div class="card-body text-center py-3">

                <div class="d-flex flex-column align-items-center gap-2">

                    <span class="skeleton-block"
                          style="width: 80%;"></span>

                    <span class="skeleton-block"
                          style="width: 70%;"></span>

                </div>

            </div>

        </div>

    </div>


    <!-- ================================================= -->
    <!-- GERENCIAS / SUBDIRECCIONES                        -->
    <!-- ================================================= -->

    <div class="d-flex justify-content-center gap-4 mb-5">

        <!-- Planificación -->
        <div class="card shadow-sm border rounded-3"
             style="width: 160px;">

            <div class="card-body text-center py-3">

                <div class="d-flex flex-column align-items-center gap-2">

                    <span class="skeleton-block"
                          style="width: 85%;"></span>

                    <span class="skeleton-block"
                          style="width: 65%;"></span>

                    <span class="skeleton-block"
                          style="width: 50%;"></span>

                </div>

            </div>

        </div>


        <!-- Gerencia Administrativa -->
        <div class="card shadow-sm border rounded-3"
             style="width: 160px;">

            <div class="card-body text-center py-3">

                <div class="d-flex flex-column align-items-center gap-2">

                    <span class="skeleton-block"
                          style="width: 85%;"></span>

                    <span class="skeleton-block"
                          style="width: 70%;"></span>

                    <span class="skeleton-block"
                          style="width: 55%;"></span>

                </div>

            </div>

        </div>


        <!-- Recursos Judiciales -->
        <div class="card shadow-sm border rounded-3"
             style="width: 160px;">

            <div class="card-body text-center py-3">

                <div class="d-flex flex-column align-items-center gap-2">

                    <span class="skeleton-block"
                          style="width: 85%;"></span>

                    <span class="skeleton-block"
                          style="width: 65%;"></span>

                    <span class="skeleton-block"
                          style="width: 50%;"></span>

                </div>

            </div>

        </div>


        <!-- Recursos Jerárquicos -->
        <div class="card shadow-sm border rounded-3"
             style="width: 160px;">

            <div class="card-body text-center py-3">

                <div class="d-flex flex-column align-items-center gap-2">

                    <span class="skeleton-block"
                          style="width: 85%;"></span>

                    <span class="skeleton-block"
                          style="width: 70%;"></span>

                    <span class="skeleton-block"
                          style="width: 55%;"></span>

                </div>

            </div>

        </div>

    </div>


    <!-- ================================================= -->
    <!-- SECRETARÍAS                                       -->
    <!-- ================================================= -->

    <div class="d-flex justify-content-center gap-4 mb-5">

        <!-- Secretaría Técnica -->
        <div class="card shadow-sm border rounded-3"
             style="width: 155px;">

            <div class="card-body text-center py-3">

                <div class="d-flex flex-column align-items-center gap-2">

                    <span class="skeleton-block"
                          style="width: 80%;"></span>

                    <span class="skeleton-block"
                          style="width: 60%;"></span>

                </div>

            </div>

        </div>


        <!-- Secretaría Jurídica -->
        <div class="card shadow-sm border rounded-3"
             style="width: 155px;">

            <div class="card-body text-center py-3">

                <div class="d-flex flex-column align-items-center gap-2">

                    <span class="skeleton-block"
                          style="width: 80%;"></span>

                    <span class="skeleton-block"
                          style="width: 60%;"></span>

                </div>

            </div>

        </div>


        <!-- Secretaría de Cámara -->
        <div class="card shadow-sm border rounded-3"
             style="width: 155px;">

            <div class="card-body text-center py-3">

                <div class="d-flex flex-column align-items-center gap-2">

                    <span class="skeleton-block"
                          style="width: 80%;"></span>

                    <span class="skeleton-block"
                          style="width: 60%;"></span>

                </div>

            </div>

        </div>

    </div>


    <!-- ================================================= -->
    <!-- REGIONES                                          -->
    <!-- ================================================= -->

    <div class="row justify-content-center g-5">


        <!-- ================================================= -->
        <!-- CHUQUISACA                                        -->
        <!-- ================================================= -->

        <div class="col-auto">

            <div class="d-flex flex-column align-items-center">

                <!-- Dirección Regional -->
                <div class="card shadow-sm border rounded-3 mb-4"
                     style="width: 180px;">

                    <div class="card-body text-center py-3">

                        <div class="d-flex flex-column align-items-center gap-2">

                            <span class="skeleton-block"
                                  style="width: 85%;"></span>

                            <span class="skeleton-block"
                                  style="width: 70%;"></span>

                        </div>

                    </div>

                </div>


                <!-- Secretarías -->
                <div class="d-flex gap-3">

                    <!-- Secretaría Jurídica -->
                    <div class="card shadow-sm border rounded-3"
                         style="width: 150px;">

                        <div class="card-body text-center py-3">

                            <div class="d-flex flex-column align-items-center gap-2">

                                <span class="skeleton-block"
                                      style="width: 85%;"></span>

                                <span class="skeleton-block"
                                      style="width: 65%;"></span>

                            </div>

                        </div>

                    </div>


                    <!-- Secretaría Cámara -->
                    <div class="card shadow-sm border rounded-3"
                         style="width: 150px;">

                        <div class="card-body text-center py-3">

                            <div class="d-flex flex-column align-items-center gap-2">

                                <span class="skeleton-block"
                                      style="width: 85%;"></span>

                                <span class="skeleton-block"
                                      style="width: 65%;"></span>

                            </div>

                        </div>

                    </div>

                </div>


                <!-- Representación -->
                <div class="card shadow-sm border rounded-3 mt-4"
                     style="width: 150px;">

                    <div class="card-body text-center py-3">

                        <div class="d-flex flex-column align-items-center gap-2">

                            <span class="skeleton-block"
                                  style="width: 85%;"></span>

                            <span class="skeleton-block"
                                  style="width: 65%;"></span>

                            <span class="skeleton-block"
                                  style="width: 45%;"></span>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- ================================================= -->
        <!-- COCHABAMBA                                        -->
        <!-- ================================================= -->

        <div class="col-auto">

            <div class="d-flex flex-column align-items-center">

                <!-- Dirección Regional -->
                <div class="card shadow-sm border rounded-3 mb-4"
                     style="width: 180px;">

                    <div class="card-body text-center py-3">

                        <div class="d-flex flex-column align-items-center gap-2">

                            <span class="skeleton-block"
                                  style="width: 85%;"></span>

                            <span class="skeleton-block"
                                  style="width: 70%;"></span>

                        </div>

                    </div>

                </div>


                <!-- Secretarías -->
                <div class="d-flex gap-3">

                    <div class="card shadow-sm border rounded-3"
                         style="width: 150px;">

                        <div class="card-body text-center py-3">

                            <div class="d-flex flex-column align-items-center gap-2">

                                <span class="skeleton-block"
                                      style="width: 85%;"></span>

                                <span class="skeleton-block"
                                      style="width: 65%;"></span>

                            </div>

                        </div>

                    </div>


                    <div class="card shadow-sm border rounded-3"
                         style="width: 150px;">

                        <div class="card-body text-center py-3">

                            <div class="d-flex flex-column align-items-center gap-2">

                                <span class="skeleton-block"
                                      style="width: 85%;"></span>

                                <span class="skeleton-block"
                                      style="width: 65%;"></span>

                            </div>

                        </div>

                    </div>


                    <div class="card shadow-sm border rounded-3"
                         style="width: 150px;">

                        <div class="card-body text-center py-3">

                            <div class="d-flex flex-column align-items-center gap-2">

                                <span class="skeleton-block"
                                      style="width: 85%;"></span>

                                <span class="skeleton-block"
                                      style="width: 65%;"></span>

                            </div>

                        </div>

                    </div>

                </div>


                <!-- Representación -->
                <div class="card shadow-sm border rounded-3 mt-4"
                     style="width: 150px;">

                    <div class="card-body text-center py-3">

                        <div class="d-flex flex-column align-items-center gap-2">

                            <span class="skeleton-block"
                                  style="width: 85%;"></span>

                            <span class="skeleton-block"
                                  style="width: 65%;"></span>

                            <span class="skeleton-block"
                                  style="width: 45%;"></span>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- ================================================= -->
        <!-- LA PAZ                                            -->
        <!-- ================================================= -->

        <div class="col-auto">

            <div class="d-flex flex-column align-items-center">

                <!-- Dirección Regional -->
                <div class="card shadow-sm border rounded-3 mb-4"
                     style="width: 180px;">

                    <div class="card-body text-center py-3">

                        <div class="d-flex flex-column align-items-center gap-2">

                            <span class="skeleton-block"
                                  style="width: 85%;"></span>

                            <span class="skeleton-block"
                                  style="width: 70%;"></span>

                        </div>

                    </div>

                </div>


                <!-- Subdirección Tributaria -->
                <div class="card shadow-sm border rounded-3 mb-4"
                     style="width: 160px;">

                    <div class="card-body text-center py-3">

                        <div class="d-flex flex-column align-items-center gap-2">

                            <span class="skeleton-block"
                                  style="width: 85%;"></span>

                            <span class="skeleton-block"
                                  style="width: 65%;"></span>

                        </div>

                    </div>

                </div>


                <!-- Secretarías -->
                <div class="d-flex gap-3">

                    <div class="card shadow-sm border rounded-3"
                         style="width: 150px;">

                        <div class="card-body text-center py-3">

                            <div class="d-flex flex-column align-items-center gap-2">

                                <span class="skeleton-block"
                                      style="width: 85%;"></span>

                                <span class="skeleton-block"
                                      style="width: 65%;"></span>

                            </div>

                        </div>

                    </div>


                    <div class="card shadow-sm border rounded-3"
                         style="width: 150px;">

                        <div class="card-body text-center py-3">

                            <div class="d-flex flex-column align-items-center gap-2">

                                <span class="skeleton-block"
                                      style="width: 85%;"></span>

                                <span class="skeleton-block"
                                      style="width: 65%;"></span>

                            </div>

                        </div>

                    </div>


                    <div class="card shadow-sm border rounded-3"
                         style="width: 150px;">

                        <div class="card-body text-center py-3">

                            <div class="d-flex flex-column align-items-center gap-2">

                                <span class="skeleton-block"
                                      style="width: 85%;"></span>

                                <span class="skeleton-block"
                                      style="width: 65%;"></span>

                            </div>

                        </div>

                    </div>

                </div>


                <!-- Representación -->
                <div class="card shadow-sm border rounded-3 mt-4"
                     style="width: 150px;">

                    <div class="card-body text-center py-3">

                        <div class="d-flex flex-column align-items-center gap-2">

                            <span class="skeleton-block"
                                  style="width: 85%;"></span>

                            <span class="skeleton-block"
                                  style="width: 65%;"></span>

                            <span class="skeleton-block"
                                  style="width: 45%;"></span>

                        </div>

                    </div>

                </div>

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
@endsection
