<style>
    .fab-container {
        position: fixed;
        bottom: 30px;
        right: 30px;
        display: flex;
        flex-direction: column-reverse;
        align-items: center;
        z-index: 1000;
    }

    .fab {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: var(--ait-primary);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 1.4rem;
        transition: transform .3s ease;
        z-index: 2;
    }

    /* Rota el icono principal cuando el menu esta abierto */
    .fab-container.active .fab {
        transform: rotate(45deg);
    }

    .sub-button {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        margin-bottom: 12px;
        background: transparent;
        opacity: 0;
        transform: scale(.5) translateY(20px);
        pointer-events: none;
        transition: opacity .25s ease, transform .25s ease;
    }
    /* Se muestran solo cuando el contenedor tiene la clase "active" */
    .fab-container.active .sub-button {
        opacity: 1;
        transform: scale(1) translateY(0);
        pointer-events: auto;
    }
    .sub-button a {
        color: inherit;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-decoration: none;
    }
    .sub-button img {
        width: 44px;
        height: 44px;
        object-fit: contain;
        transition: transform .2s ease;
    }
    .sub-button span {
        font-size: 10px;
        color: #000000;
        margin-top: 4px;
        white-space: nowrap;
    }
    [data-theme="dark"] .sub-button span,
    .dark-only .sub-button span {
        color: #ffffff;
    }

    .sub-button:hover img {
        transform: scale(1.12);
    }
</style>

<div class="fab-container" id="fabContainer">
    <div class="fab shadow" id="fabToggle">
        <i class="bi bi-laptop"></i>
    </div>
</div>

<script>
    const fabContainer = document.getElementById('fabContainer');
    const fabToggle = document.getElementById('fabToggle');
    fabToggle.addEventListener('click', function(e) {
        e.stopPropagation();
        fabContainer.classList.toggle('active');
    });
    // cierra el menu si se hace click fuera de el
    document.addEventListener('click', function(e) {
        if (!fabContainer.contains(e.target)) {
            fabContainer.classList.remove('active');
        }
    });
</script>

<script>
    const API_URL = "{{ env('API_URL_DESARROLLO') }}";
    const CACHE_KEY = 'intranet-sistemas';
    const CACHE_TIME = 5 * 60 * 1000; //5 minutos

    async function obtenerSistemas() {
        const cache = localStorage.getItem(CACHE_KEY);

        if (cache) {
            try {
                const { data, expires } = JSON.parse(cache);
                if (Date.now() < expires) {
                    return data;
                }
                localStorage.removeItem(CACHE_KEY);
            } catch (e) {
                localStorage.removeItem(CACHE_KEY);
            }
        }
        // Si no hay caché o expiró realiza una peticion al servidor 
        try {
            const response = await fetch(`${API_URL}/intranet/obtener_sistemas`);
            if (!response.ok) {
                throw new Error(`Error HTTP: ${response.status}`);
            }
            const json = await response.json();
            const data = json.sistemas || json;
            // Guardar en localStorage con tiempo de expiración
            localStorage.setItem(
                CACHE_KEY,
                JSON.stringify({
                    data: data,
                    expires: Date.now() + CACHE_TIME
                })
            );
            return data;
        } catch (error) {
            console.error('Error al obtener sistemas:', error);
            return null;
        }
    }
    // Función para renderizar los sub-botones en el contenedor #fabContainer
    async function renderizarSistemas() {
        const sistemas = await obtenerSistemas();
        if (!sistemas || !Array.isArray(sistemas) || sistemas.length === 0) return;
        const fabContainer = document.getElementById('fabContainer');
        fabContainer.querySelectorAll('.sub-button').forEach(btn => btn.remove());
        sistemas.forEach(sistema => {
            if (sistema.estado !== undefined && Number(sistema.estado) !== 1) return;
            const subButton = document.createElement('div');
            subButton.className = 'sub-button';
            const url = sistema.url || '#';
            const nombre = sistema.descripcion || sistema.nombre || '';
            const imagen = sistema.icono || sistema.imagen || '';
            subButton.innerHTML = `
                <a href="${url}" target="_blank" title="${nombre}">
                    <img src="${imagen}" alt="${nombre}">
                    <span>${nombre}</span>
                </a>
            `;
            fabContainer.appendChild(subButton);
        });
    }
    // Cargar automáticamente al abrir la página
    document.addEventListener('DOMContentLoaded', renderizarSistemas);
</script>
