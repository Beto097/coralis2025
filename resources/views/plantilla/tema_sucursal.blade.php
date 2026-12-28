@php
    $__temaSucursal = \App\Models\ConfiguracionSucursal::obtener();
@endphp
<style id="tema-sucursal-css">
    :root {
        --coralis-primary: {{ $__temaSucursal->color_primario }};
        --coralis-primary-hover: {{ $__temaSucursal->color_primario_hover }};
        --coralis-secondary: {{ $__temaSucursal->color_secundario }};
        --coralis-success: {{ $__temaSucursal->color_exito }};
        --coralis-sidebar-bg: {{ $__temaSucursal->color_sidebar }};
        --coralis-sidebar-text: {{ $__temaSucursal->color_sidebar_texto }};
        --coralis-navbar-text: {{ $__temaSucursal->color_navbar_texto }};
    }

    /* Barra superior */
    .wrapper.theme-4-active .navbar.navbar-inverse.navbar-fixed-top,
    .wrapper.theme-4-active .navbar.navbar-inverse.navbar-fixed-top .mobile-only-brand {
        background: var(--coralis-primary) !important;
    }

    .wrapper.theme-4-active .navbar.navbar-inverse.navbar-fixed-top .nav-header {
        border-right: 1px solid var(--coralis-primary) !important;
    }

    .wrapper.theme-4-active .navbar.navbar-inverse.navbar-fixed-top .nav > li > a,
    .wrapper.theme-4-active .navbar.navbar-inverse.navbar-fixed-top .nav > li > a:hover,
    .wrapper.theme-4-active .navbar.navbar-inverse.navbar-fixed-top .nav > li > a:focus,
    .wrapper.theme-4-active .navbar.navbar-inverse.navbar-fixed-top .nav > li > a:active,
    .wrapper.theme-4-active .navbar.navbar-inverse.navbar-fixed-top .toggle-left-nav-btn,
    .wrapper.theme-4-active .navbar.navbar-inverse.navbar-fixed-top .toggle-left-nav-btn i,
    .wrapper.theme-4-active .navbar.navbar-inverse.navbar-fixed-top .mobile-only-view i {
        color: var(--coralis-navbar-text) !important;
    }

    /* Menú lateral */
    .wrapper.theme-4-active .fixed-sidebar-left .side-nav {
        background: var(--coralis-sidebar-bg) !important;
    }

    .wrapper.theme-4-active .fixed-sidebar-left .side-nav > li > a,
    .wrapper.theme-4-active .fixed-sidebar-left .side-nav li ul li a,
    .wrapper.theme-4-active .fixed-sidebar-left .side-nav .navigation-header span {
        color: var(--coralis-sidebar-text);
    }

    .wrapper.theme-4-active.pimary-color-blue .fixed-sidebar-left .side-nav > li > a.active,
    .wrapper.theme-4-active .fixed-sidebar-left .side-nav > li > a:hover,
    .wrapper.theme-4-active .fixed-sidebar-left .side-nav li ul li a:hover {
        color: var(--coralis-primary) !important;
    }

    /* Botones principales, info y éxito */
    .btn.btn-primary,
    .dt-buttons .dt-button {
        background: var(--coralis-primary);
        border-color: var(--coralis-primary);
    }

    .btn.btn-primary:hover,
    .btn.btn-primary:focus,
    .btn.btn-primary:active,
    .dt-buttons .dt-button:hover {
        background: var(--coralis-primary-hover);
        border-color: var(--coralis-primary-hover);
    }

    .btn.btn-info {
        background: var(--coralis-secondary);
        border-color: var(--coralis-secondary);
    }

    .btn.btn-info:hover,
    .btn.btn-info:focus,
    .btn.btn-info:active {
        background: var(--coralis-secondary);
        border-color: var(--coralis-secondary);
        opacity: 0.88;
    }

    .btn.btn-success {
        background: var(--coralis-success);
        border-color: var(--coralis-success);
    }

    .btn.btn-success:hover,
    .btn.btn-success:focus,
    .btn.btn-success:active {
        background: var(--coralis-success);
        border-color: var(--coralis-success);
        opacity: 0.88;
    }

    /* Etiquetas */
    .label.label-primary {
        background: var(--coralis-primary);
    }

    .label.label-info {
        background: var(--coralis-secondary);
    }

    .label.label-success {
        background: var(--coralis-success);
    }

    /* Paginación DataTables */
    .dataTables_wrapper .dataTables_paginate .paginate_button.current,
    .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover,
    .dataTables_wrapper .dataTables_paginate .paginate_button:hover,
    .dataTables_wrapper .dataTables_paginate .paginate_button:active,
    .dataTables_wrapper .dataTables_paginate .paginate_button:focus {
        background: var(--coralis-success) !important;
        border-color: var(--coralis-success) !important;
        color: #fff !important;
    }

    /* Ajuste limpio y centrado de logos en navbar (compatible con cualquier proporción) */
    .navbar.navbar-inverse.navbar-fixed-top .nav-header {
        padding: 0 12px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
    }

    .navbar.navbar-inverse.navbar-fixed-top .nav-header .logo-wrap {
        width: 100% !important;
        height: 100% !important;
        padding: 0 !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
    }

    .navbar.navbar-inverse.navbar-fixed-top .nav-header .logo-wrap > a {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 10px;
        width: 100%;
        height: 100%;
        text-decoration: none;
    }

    .navbar.navbar-inverse.navbar-fixed-top .nav-header .logo-wrap .brand-img {
        position: static !important;
        top: auto !important;
        left: auto !important;
        max-height: 44px !important;
        max-width: 44px !important;
        width: auto !important;
        height: auto !important;
        object-fit: contain !important;
        flex-shrink: 0;
        display: block;
    }

    .navbar.navbar-inverse.navbar-fixed-top .nav-header .logo-wrap .brand-img1 {
        position: static !important;
        max-height: 44px !important;
        max-width: 145px !important;
        width: auto !important;
        height: auto !important;
        object-fit: contain !important;
        flex-shrink: 1;
        display: block;
    }

    @media (min-width: 1025px) {
        .wrapper.slide-nav-toggle:not(.sidebar-hover) .navbar.navbar-inverse.navbar-fixed-top .nav-header {
            padding: 0 6px !important;
        }
        .wrapper.slide-nav-toggle:not(.sidebar-hover) .navbar.navbar-inverse.navbar-fixed-top .nav-header .logo-wrap .brand-img {
            max-width: 30px !important;
            max-height: 30px !important;
        }
        .wrapper.slide-nav-toggle:not(.sidebar-hover) .navbar.navbar-inverse.navbar-fixed-top .nav-header .logo-wrap .brand-img1 {
            display: none !important;
        }
    }

    @media (max-width: 1024px) {
        /* Mantener el color de la sucursal en barra superior móvil y desplegables */
        .wrapper.theme-4-active .navbar.navbar-inverse.navbar-fixed-top .nav-header {
            background: var(--coralis-primary) !important;
            border-right: none !important;
            padding: 0 90px 0 50px !important;
        }

        .wrapper.theme-4-active .navbar.navbar-inverse.navbar-fixed-top .mobile-only-nav {
            background: var(--coralis-primary-hover) !important;
        }

        .wrapper.theme-4-active .navbar.navbar-inverse.navbar-fixed-top .top-nav-search .input-group input {
            background: var(--coralis-primary) !important;
            color: var(--coralis-navbar-text) !important;
        }

        .wrapper.theme-4-active .navbar.navbar-inverse.navbar-fixed-top a.toggle-left-nav-btn,
        .wrapper.theme-4-active .navbar.navbar-inverse.navbar-fixed-top a#toggle_mobile_nav,
        .wrapper.theme-4-active .navbar.navbar-inverse.navbar-fixed-top a#toggle_mobile_search {
            z-index: 5;
            color: var(--coralis-navbar-text) !important;
        }

        /* Pastilla blanca centrada para que cualquier logo tenga contraste nítido en móvil */
        .navbar.navbar-inverse.navbar-fixed-top .nav-header .logo-wrap > a {
            width: auto !important;
            height: 44px !important;
            padding: 4px 12px !important;
            background: #ffffff;
            border-radius: 6px;
            gap: 8px;
        }

        .navbar.navbar-inverse.navbar-fixed-top .nav-header .logo-wrap .brand-img {
            max-height: 32px !important;
            max-width: 34px !important;
        }

        .navbar.navbar-inverse.navbar-fixed-top .nav-header .logo-wrap .brand-img1 {
            display: block !important;
            max-height: 32px !important;
            max-width: 115px !important;
        }

        /* Evitar que el texto pegue al borde izquierdo/derecho en móvil */
        .page-wrapper {
            padding-left: 15px !important;
            padding-right: 15px !important;
        }
    }
</style>
