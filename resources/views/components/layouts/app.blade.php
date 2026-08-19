<!DOCTYPE html>
<html lang="en">

<head>
    @include('components.layouts.head')
    @include('components.layouts.css')
    @stack('styles')
</head>
<body>
    <!-- loader starts-->
    <div class="loader-wrapper">
        <div class="loader-index">
            <span></span>
        </div>
        <svg>
            <filter id="goo">
                <feGaussianBlur in="SourceGraphic" stdDeviation="11" result="blur"></feGaussianBlur>
                <feColorMatrix in="blur"
                    values="1 0 0 0 0
                            0 1 0 0 0
                            0 0 1 0 0
                            0 0 0 19 -9"
                    result="goo">
                </feColorMatrix>
            </filter>
        </svg>
    </div>
    <!-- loader ends-->

    <!-- Boton para subir al inicio -->
    <div class="tap-top">
        <i data-feather="chevrons-up"></i>
    </div>
    <!-- Boton para subir al inicio end-->

    <!-- page-wrapper Start-->
    <div class="page-wrapper compact-wrapper" id="pageWrapper">
        {{-- Header --}}
        @include('components.layouts.header')
        <div class="page-body-wrapper horizontal-menu">
            {{-- Sidebar --}}
            @include('components.layouts.sidebar')
            <div class="page-body principal">
                {{-- Hero opcional --}}
                @yield('hero')

                {{-- Contenido principal --}}
                @yield('main_content')
            </div>

            {{-- Footer --}}
            @include('components.layouts.footer')

        </div>
    </div>
    {{-- Scripts globales --}}
    @include('components.layouts.scripts')
    {{-- Scripts específicos de la vista --}}
    @stack('scripts')
</body>

</html>
