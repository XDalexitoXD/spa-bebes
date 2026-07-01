<div id="scrollbar">
    <div class="container-fluid">
        <div id="two-column-menu"></div>
        <ul class="navbar-nav" id="navbar-nav">
            <li class="menu-title">
                <span class="menu-title-text" data-key="t-menu">MENÚ PRINCIPAL</span>
            </li>







        </ul>
    </div>
</div>

<style>
    /* Sobrescribir algunos estilos para asegurar visibilidad en tema oscuro */
    [data-sidebar="dark"] .navbar-nav .menu-title span {
        color: rgba(255, 255, 255, 0.5) !important;
        font-size: 11px;
        text-transform: uppercase;
        font-weight: 600;
        letter-spacing: 0.05em;
    }

    [data-sidebar="dark"] .navbar-nav .nav-link {
        color: rgba(255, 255, 255, 0.7) !important;
    }

    [data-sidebar="dark"] .navbar-nav .nav-link:hover {
        color: #ffffff !important;
        background-color: rgba(255, 255, 255, 0.05);
    }

    [data-sidebar="dark"] .navbar-nav .nav-link.active {
        color: #ffffff !important;
        background-color: rgba(10, 179, 156, 0.2);
    }

    [data-sidebar="dark"] .navbar-nav .nav-link.active::before {
        background-color: #0ab39c;
    }

    [data-sidebar="dark"] .menu-dropdown {
        background-color: rgba(0, 0, 0, 0.2);
        border-left-color: rgba(10, 179, 156, 0.3);
    }

    [data-sidebar="dark"] .menu-dropdown .nav-link {
        color: rgba(255, 255, 255, 0.6) !important;
    }

    [data-sidebar="dark"] .menu-dropdown .nav-link:hover,
    [data-sidebar="dark"] .menu-dropdown .nav-link.active {
        color: #ffffff !important;
        background-color: rgba(255, 255, 255, 0.05);
    }

    /* Asegurar que los iconos sean visibles */
    [data-sidebar="dark"] .navbar-nav .nav-link i {
        color: rgba(255, 255, 255, 0.7) !important;
    }

    [data-sidebar="dark"] .navbar-nav .nav-link:hover i,
    [data-sidebar="dark"] .navbar-nav .nav-link.active i {
        color: #ffffff !important;
    }

    /* Flechas del menú */
    .menu-arrow {
        display: inline-block;
        transition: transform 0.2s ease;
        margin-left: auto;
    }

    .menu-arrow::before {
        content: "\EA6E";
        font-family: remixicon;
        font-size: 1.125rem;
        line-height: 1;
    }

    .nav-link[aria-expanded="true"] .menu-arrow {
        transform: rotate(90deg);
    }

    /* Badge para el dashboard */
    .badge.bg-success-subtle.text-success {
        background-color: rgba(10, 179, 156, 0.15) !important;
        border: 1px solid rgba(10, 179, 156, 0.3);
    }

    /* Ajustes para mantener consistencia visual */
    .navbar-nav .nav-link {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .navbar-nav .nav-link span:not(.badge) {
        flex: 1;
    }

    /* Iconos en submenús */
    .menu-dropdown .nav-link i {
        font-size: 14px;
        width: 20px;
        text-align: center;
    }

    /* Mejorar la indentación visual */
    .menu-dropdown .menu-dropdown .nav-link {
        padding-left: 60px !important;
    }

    .menu-dropdown .menu-dropdown .menu-dropdown .nav-link {
        padding-left: 80px !important;
    }

    /* Scrollbar personalizada para sidebar oscuro */
    #scrollbar::-webkit-scrollbar {
        width: 4px;
    }

    #scrollbar::-webkit-scrollbar-track {
        background: rgba(255, 255, 255, 0.05);
    }

    #scrollbar::-webkit-scrollbar-thumb {
        background: rgba(10, 179, 156, 0.5);
        border-radius: 4px;
    }

    #scrollbar::-webkit-scrollbar-thumb:hover {
        background: rgba(10, 179, 156, 0.8);
    }
</style>

<script>
    // Script para manejar el estado activo y las flechas
    document.addEventListener('DOMContentLoaded', function() {
        // Función para actualizar el estado activo basado en la URL
        function updateActiveState() {
            const currentPath = window.location.pathname;
            const allLinks = document.querySelectorAll('.navbar-nav a[href]');

            // Remover estado activo de todos los enlaces
            allLinks.forEach(link => {
                link.classList.remove('active');
            });

            // Marcar el enlace activo actual
            allLinks.forEach(link => {
                const href = link.getAttribute('href');

                // Solo procesar enlaces que no sean para colapsar
                if (href && !href.startsWith('#')) {
                    try {
                        // Si es una URL completa
                        const url = new URL(href, window.location.origin);
                        if (currentPath === url.pathname) {
                            link.classList.add('active');
                            expandParentMenus(link);
                        }
                    } catch (e) {
                        // Si es una ruta relativa
                        if (currentPath === href || currentPath.startsWith(href)) {
                            link.classList.add('active');
                            expandParentMenus(link);
                        }
                    }
                }
            });

            // Actualizar flechas basado en menús expandidos
            updateMenuArrows();
        }

        // Función para expandir menús padres
        function expandParentMenus(element) {
            let parentCollapse = element.closest('.collapse');

            while (parentCollapse) {
                const collapseId = parentCollapse.id;
                const trigger = document.querySelector(`[href="#${collapseId}"]`);

                if (trigger) {
                    // Expandir el menú
                    trigger.classList.remove('collapsed');
                    trigger.setAttribute('aria-expanded', 'true');
                    parentCollapse.classList.add('show');

                    // Marcar como activo
                    trigger.classList.add('active');
                }

                parentCollapse = parentCollapse.parentElement.closest('.collapse');
            }
        }

        // Función para actualizar flechas del menú
        function updateMenuArrows() {
            const collapseTriggers = document.querySelectorAll('[data-bs-toggle="collapse"]');

            collapseTriggers.forEach(trigger => {
                const targetId = trigger.getAttribute('href');
                const target = document.querySelector(targetId);

                if (target && target.classList.contains('show')) {
                    trigger.setAttribute('aria-expanded', 'true');
                    const arrow = trigger.querySelector('.menu-arrow');
                    if (arrow) {
                        arrow.style.transform = 'rotate(90deg)';
                    }
                }
            });
        }

        // Manejar clics en elementos del menú
        document.querySelectorAll('[data-bs-toggle="collapse"]').forEach(trigger => {
            trigger.addEventListener('click', function() {
                const arrow = this.querySelector('.menu-arrow');
                if (arrow) {
                    if (this.getAttribute('aria-expanded') === 'true') {
                        arrow.style.transform = 'rotate(0deg)';
                    } else {
                        arrow.style.transform = 'rotate(90deg)';
                    }
                }

                // Marcar como activo al hacer clic
                this.classList.add('active');
            });
        });

        // Inicializar estado
        updateActiveState();

        // Escuchar cambios de navegación (útil si usas AJAX o SPA)
        window.addEventListener('popstate', updateActiveState);

        // Opcional: Si usas navegación AJAX, llama a updateActiveState después de cada navegación
    });
</script>
