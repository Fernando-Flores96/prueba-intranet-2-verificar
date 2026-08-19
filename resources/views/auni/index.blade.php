@extends('layouts.master')

@section('title', 'AUNI')

@section('css')
    <!-- Aquí puedes agregar estilos CSS específicos SOLO para esta página (Opcional) -->
    <!-- Ejemplo: <link rel="stylesheet" href="{{ asset('assets/css/mi-estilo.css') }}"> -->
@endsection

@section('main_content')



  




@endsection

@section('scripts')
    <script>
        (function($) {
            "use strict";
            $('[data-bs-toggle="tooltip"]').tooltip();
        })(jQuery);
    </script>

    <script>
        const API_URL_AUNI = "{{ env('API_URL_DESARROLLO') }}";
        const CACHE_KEY_AUNI = 'intranet-auni';
        const CACHE_TIME_AUNI = 30 * 60 * 1000; // 30 minutos
        let AUNI = [];           // Se llena con la API o la Caché
        let filtros_auni = [];   // Registros filtrados
        let pagina_actual = 1;
        //const tarjetas_x_pagina = 20;     // Cantidad de tarjetas por página

        async function obtenerCategorias() {
            const cache_auni = localStorage.getItem(CACHE_KEY_AUNI);
            if (cache_auni) {
                try {
                    const { data_auni, expires_auni } = JSON.parse(cache_auni);
                    if (Date.now() < expires_auni && Array.isArray(data_auni) && data_auni.length > 0) {
                        return data_personal;
                    }
                    localStorage.removeItem(CACHE_KEY_PERSONAL);
                } catch (e) {
                    localStorage.removeItem(CACHE_KEY_PERSONAL);
                }
            }

            // Si no hay cache o expiro vuelbe hacer la peticion al servidor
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



    </script>
@endsection
