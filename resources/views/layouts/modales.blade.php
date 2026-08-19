@php
    $modalRatio = $modalRatio ?? '1 / 1';
@endphp
<style>
    .modal-responsive-square {
        max-width: 90vh !important;
        width: 100%;
    }
    .modal-content-ratio {
        aspect-ratio: {{ $modalRatio }};
    }
</style>
<!-- Modal con Carrusel de Imágenes -->
<div class="modal fade" id="exampleModalCenter" tabindex="-1" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-responsive-square">
    <div class="modal-content modal-content-ratio overflow-hidden border-0 bg-transparent shadow-none">
      
      <!-- Botón de Cierre Flotante -->
      <div class="modal-header border-0 position-absolute w-100 z-3 p-3 d-flex justify-content-end" style="top: 0; right: 0; pointer-events: none;">
        <button type="button" class="btn-close bg-white rounded-circle" data-bs-dismiss="modal" aria-label="Close" style="padding: 12px; pointer-events: auto; opacity: 1;"></button>
      </div>

      <div class="modal-body p-0 h-100 rounded-none">
          <!-- Carrusel de Bootstrap 5 -->
          <div id="anunciosCarousel" class="carousel slide h-100" data-bs-ride="carousel">
              <div class="carousel-inner h-100 rounded shadow-lg" id="carouselAnunciosInner" style="background-color: rgba(0, 0, 0, 0.3); backdrop-filter: blur(0px);">
                  <!-- Los elementos del carrusel se generarán dinámicamente -->
              </div>
              
              <!-- Controles del Carrusel -->
              <button class="carousel-control-prev h-100" id="carouselPrevBtn" type="button" data-bs-target="#anunciosCarousel" data-bs-slide="prev" style="width: 15%;">
                  <div class="d-flex align-items-center justify-content-center bg-dark rounded-circle" style="width: 45px; height: 45px; --bs-bg-opacity: .5;">
                      <span class="carousel-control-prev-icon" aria-hidden="true" style="width: 20px; height: 20px;"></span>
                  </div>
                  <span class="visually-hidden">Anterior</span>
              </button>
              <button class="carousel-control-next h-100" id="carouselNextBtn" type="button" data-bs-target="#anunciosCarousel" data-bs-slide="next" style="width: 15%;">
                  <div class="d-flex align-items-center justify-content-center bg-dark rounded-circle" style="width: 45px; height: 45px; --bs-bg-opacity: .5;">
                      <span class="carousel-control-next-icon" aria-hidden="true" style="width: 20px; height: 20px;"></span>
                  </div>
                  <span class="visually-hidden">Siguiente</span>
              </button>
          </div>
      </div>
    </div>
  </div>
</div>

<script>
    const CACHE_KEY_ANUNCIOS = 'intranet-anuncios';
    const CACHE_TIME_ANUNCIOS = 5 * 60 * 1000; // 5 minutos

    // 1. Función para obtener anuncios de localStorage o API
    async function obtenerAnuncios() {
        const cache_anuncios = localStorage.getItem(CACHE_KEY_ANUNCIOS);
        if (cache_anuncios) {
            try {
                const { data_anuncios, expires_anuncios } = JSON.parse(cache_anuncios);
                if (Date.now() < expires_anuncios) {
                    return data_anuncios;
                }
                // Si expiró la caché
                localStorage.removeItem(CACHE_KEY_ANUNCIOS);
            } catch (e) {
                localStorage.removeItem(CACHE_KEY_ANUNCIOS);
            }
        }

        // Si no hay caché o expiró -> pedir al servidor
        try {
            const API_URL_ANUNCIOS = "{{ env('API_URL_DESARROLLO') }}";
            const response = await fetch(`${API_URL_ANUNCIOS}/intranet/obtener_anuncios`);
            if (!response.ok) {
                throw new Error(`Error HTTP: ${response.status}`);
            }
            const json = await response.json();
            const data_anuncios = json.anuncios || json;

            // Guardar en localStorage con tiempo de expiración
            localStorage.setItem(
                CACHE_KEY_ANUNCIOS,
                JSON.stringify({
                    data_anuncios: data_anuncios,
                    expires_anuncios: Date.now() + CACHE_TIME_ANUNCIOS
                })
            );
            return data_anuncios;
        } catch (error) {
            console.error('Error al obtener anuncios:', error);
            return null;
        }
    }

    // Clave para registrar en sessionStorage si el modal ya fue mostrado en la sesión actual
    const SESSION_KEY_MODAL = 'intranet-modal-anuncios-visto';

    // 2. Función para renderizar los anuncios en el carrusel y mostrar el modal
    async function renderizarModalAnuncios() {
        // =========================================================================
        // DETECCIÓN DE RECARGA (F5 / Botón Recargar) vs NAVEGACIÓN (Clic en enlaces)
        // =========================================================================
        // Usamos la API Navigation Timing estándar del navegador:
        // - 'reload'     : El usuario presionó F5, Ctrl+R o el botón de recargar.
        // - 'navigate'   : El usuario hizo clic en un enlace o cambió de URL.
        // - 'back_forward': El usuario usó las flechas de atrás/adelante.
        const navEntries = performance.getEntriesByType('navigation');
        const esRecarga = navEntries.length > 0 
            ? navEntries[0].type === 'reload' 
            : (window.performance && window.performance.navigation && window.performance.navigation.type === 1);

        const yaFueMostrado = sessionStorage.getItem(SESSION_KEY_MODAL);

        // REGLA:
        // Si NO es una recarga (es decir, el usuario navegó haciendo clic en un enlace)
        // Y ya se mostró en esta sesión -> detenemos la ejecución para no interrumpir al usuario.
        if (!esRecarga && yaFueMostrado) {
            return;
        }

        const anuncios = await obtenerAnuncios();
        if (!anuncios || !Array.isArray(anuncios) || anuncios.length === 0) {
            return;
        }

        // Filtrar solo los anuncios activos (estado === 1)
        const anunciosActivos = anuncios.filter(anuncio => anuncio.estado === undefined || Number(anuncio.estado) === 1);

        if (anunciosActivos.length === 0) {
            return;
        }

        const carouselInner = document.getElementById('carouselAnunciosInner');
        const prevBtn = document.getElementById('carouselPrevBtn');
        const nextBtn = document.getElementById('carouselNextBtn');

        if (!carouselInner) return;

        // Limpiar contenido previo del carrusel
        carouselInner.innerHTML = '';

        // Ocultar controles de flechas si solo hay un anuncio disponible
        if (anunciosActivos.length <= 1) {
            if (prevBtn) prevBtn.style.display = 'none';
            if (nextBtn) nextBtn.style.display = 'none';
        } else {
            if (prevBtn) prevBtn.style.display = '';
            if (nextBtn) nextBtn.style.display = '';
        }

        // Construir cada slide del carrusel dinámicamente
        anunciosActivos.forEach((anuncio, index) => {
            const isActive = index === 0 ? 'active' : '';
            const titulo = anuncio.titulo || 'Anuncio';
            const rutaImagen = anuncio.ruta_imagen || '';

            const slide = document.createElement('div');
            slide.className = `carousel-item ${isActive} h-100`;
            slide.setAttribute('data-bs-interval', '4000');

            slide.innerHTML = `
                <img src="${rutaImagen}" class="d-block w-100 h-100 rounded" alt="${titulo}" style="object-fit: contain;">
            `;

            carouselInner.appendChild(slide);
        });

        // Mostrar el modal y registrar la marca en sessionStorage
        const modalElement = document.getElementById('exampleModalCenter');
        if (modalElement) {
            // Marcamos que ya se visualizó en esta sesión
            sessionStorage.setItem(SESSION_KEY_MODAL, 'true');
            const tiempoEntrada = 2000;
            const modal = bootstrap.Modal.getOrCreateInstance(modalElement);
            setTimeout(() => {
                modal.show();
            }, tiempoEntrada);
        }
    }

    // Ejecutar al terminar de cargar el DOM de la página
    document.addEventListener('DOMContentLoaded', renderizarModalAnuncios);
</script>