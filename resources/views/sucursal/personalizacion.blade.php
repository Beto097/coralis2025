@extends('plantilla.plantilla')

@section('titulo')
    Apariencia y Logos - {{ $sucursal->nombre_sucursal }}
@endsection

@section('css')
<style>
    .brand-section-card {
        margin-bottom: 20px;
    }

    .sucursal-switcher {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .preset-btn {
        border: 1px solid #d5dde3;
        background: #fff;
        color: #263238;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        margin: 0 6px 6px 0;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .preset-btn:hover {
        border-color: #90a4ae;
        background: #f5f7f9;
    }

    .preset-dot {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        display: inline-block;
        border: 1px solid rgba(0, 0, 0, 0.12);
    }

    .color-field-card {
        border: 1px solid #e6ecef;
        border-radius: 4px;
        padding: 12px;
        margin-bottom: 12px;
        background: #fafcfd;
        height: 100%;
    }

    .color-input-group {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 6px;
    }

    .color-picker-native {
        width: 44px;
        height: 36px;
        padding: 2px;
        border: 1px solid #cfd8dc;
        border-radius: 4px;
        background: #fff;
        cursor: pointer;
        flex-shrink: 0;
    }

    .color-help {
        font-size: 11px;
        color: #607d8b;
        margin-top: 5px;
        margin-bottom: 0;
        min-height: 30px;
    }

    /* Vista previa interactiva */
    .theme-preview-box {
        border: 1px solid #cfd8dc;
        border-radius: 6px;
        overflow: hidden;
        background: #f4f6f8;
    }

    .preview-navbar {
        height: 44px;
        padding: 0 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .preview-navbar-logo {
        background: #fff;
        padding: 4px 10px;
        border-radius: 4px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        height: 36px;
    }

    .preview-navbar-logo img {
        max-height: 26px;
        width: auto;
        height: auto;
        object-fit: contain;
        display: block;
    }

    .preview-navbar-logo img:first-child {
        max-width: 26px;
    }

    .preview-navbar-logo img:last-child {
        max-width: 96px;
    }

    .preview-body {
        display: flex;
        min-height: 185px;
    }

    .preview-sidebar {
        width: 155px;
        padding: 12px 10px;
        border-right: 1px solid rgba(0, 0, 0, 0.08);
        flex-shrink: 0;
    }

    .preview-menu-item {
        font-size: 12px;
        padding: 6px 8px;
        border-radius: 3px;
        margin-bottom: 4px;
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .preview-menu-item.active {
        font-weight: 600;
    }

    .preview-content {
        flex: 1;
        padding: 14px;
    }

    .preview-card {
        background: #fff;
        border: 1px solid #e1e8ed;
        border-radius: 4px;
        padding: 12px;
    }

    .preview-btn {
        border: none;
        color: #fff;
        padding: 5px 11px;
        font-size: 11px;
        border-radius: 3px;
        margin-right: 5px;
        margin-top: 6px;
        display: inline-block;
    }

    .preview-badge {
        color: #fff;
        font-size: 10px;
        padding: 3px 9px;
        border-radius: 20px;
        display: inline-block;
        margin-right: 5px;
        margin-top: 6px;
    }

    .preview-page-active {
        color: #fff;
        display: inline-block;
        padding: 3px 9px;
        border-radius: 3px;
        font-size: 11px;
        margin-left: 6px;
    }

    /* Tarjetas de logos y papelería */
    .asset-card {
        border: 1px solid #e0e7ec;
        border-radius: 5px;
        padding: 12px;
        margin-bottom: 16px;
        background: #fff;
    }

    .asset-preview-wrap {
        background: repeating-conic-gradient(#f1f4f6 0% 25%, #ffffff 0% 50%) 50% / 14px 14px;
        border: 1px solid #dce4e9;
        border-radius: 4px;
        height: 120px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        padding: 8px;
        margin-bottom: 10px;
    }

    .asset-preview-wrap.papeleria-wrap {
        height: 155px;
    }

    .asset-preview-wrap img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }

    .asset-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 6px;
        margin-bottom: 6px;
    }

    .asset-title {
        font-weight: 600;
        color: #212121;
        font-size: 13px;
        margin: 0;
    }

    .asset-desc {
        font-size: 11px;
        color: #607d8b;
        margin-bottom: 8px;
        min-height: 30px;
    }

    .asset-badge {
        font-size: 10px;
        padding: 2px 7px;
        border-radius: 12px;
        white-space: nowrap;
    }

    .asset-badge.custom {
        background: #e0f2f1;
        color: #00695c;
        border: 1px solid #b2dfdb;
    }

    .asset-badge.default {
        background: #eceff1;
        color: #546e7a;
        border: 1px solid #cfd8dc;
    }

    .asset-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-top: 8px;
    }

    .btn-compact {
        padding: 6px 14px !important;
        font-size: 12px !important;
    }

    .btn-restore-link {
        background: none;
        border: none;
        color: #d9534f;
        font-size: 11px;
        padding: 2px 4px;
        cursor: pointer;
        text-decoration: underline;
    }

    .btn-restore-link:hover {
        color: #b52b27;
    }

    .sticky-save-bar {
        background: #fff;
        border: 1px solid #d8e1e6;
        border-radius: 4px;
        padding: 12px 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 25px;
    }

    .jq-toast-wrap.top-right {
        top: 78px !important;
        right: 20px !important;
    }

    @media (max-width: 767px) {
        .preview-body {
            flex-direction: column;
        }
        .preview-sidebar {
            width: 100%;
            border-right: none;
            border-bottom: 1px solid rgba(0, 0, 0, 0.08);
        }
    }
</style>
@endsection

@section('contenido')
<div class="row">
    <br>
    <div class="col-sm-7">
        <p style="margin-top: 8px;">
            Configura la <strong>paleta de colores</strong>, los <strong>logos de la aplicación</strong> y la <strong>papelería impresa</strong> para cada sucursal.
            Los cambios aplican automáticamente a los usuarios y documentos de esa sucursal.
        </p>
    </div>
    <div class="col-sm-5 text-right">
        <div class="sucursal-switcher" style="justify-content: flex-end;">
            <label for="selectorSucursal" style="margin: 0; font-weight: 600;">Sucursal:</label>
            <select id="selectorSucursal" class="form-control" style="width: auto; min-width: 210px; display: inline-block;" onchange="if(this.value) window.location.href = this.value;">
                @foreach ($sucursales as $item)
                    <option value="{{ route('sucursal.personalizacion.edit', ['id' => $item->id]) }}" {{ $item->id == $sucursal->id ? 'selected' : '' }}>
                        {{ $item->nombre_sucursal }} {{ $item->estado_sucursal == 0 ? '(Inactiva)' : '' }}
                    </option>
                @endforeach
            </select>
            <a href="{{ route('sucursal.index') }}" class="btn btn-default btn-compact" title="Volver a sucursales">
                <i class="fa fa-arrow-left"></i> Volver
            </a>
        </div>
    </div>
    <div class="clearfix"></div>
    <br>

    <form id="formPersonalizacion" action="{{ route('sucursal.personalizacion.save', ['id' => $sucursal->id]) }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- 1. PALETA DE COLORES --}}
        <div class="col-sm-12">
            <div class="panel panel-default card-view brand-section-card">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">
                            <i class="fa fa-paint-brush"></i> Paleta de Colores — {{ $sucursal->nombre_sucursal }}
                        </h6>
                    </div>
                    <div class="pull-right">
                        <button type="button" class="btn btn-default btn-compact" onclick="if(confirm('¿Restaurar la paleta de colores predeterminada para esta sucursal?')) document.getElementById('formRestaurarColores').submit();">
                            <i class="fa fa-undo"></i> Restaurar colores
                        </button>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div style="margin-bottom: 14px;">
                            <span style="font-size: 12px; font-weight: 600; color: #455a64; margin-right: 8px;">Paletas rápidas:</span>
                            @foreach ($presets as $key => $preset)
                                <button type="button" class="preset-btn" data-preset='@json($preset['colores'])' onclick="aplicarPreset(this)">
                                    <span class="preset-dot" style="background: {{ $preset['colores']['color_primario'] }};"></span>
                                    <span class="preset-dot" style="background: {{ $preset['colores']['color_secundario'] }};"></span>
                                    {{ $preset['nombre'] }}
                                </button>
                            @endforeach
                        </div>

                        <div class="row">
                            <div class="col-md-7">
                                <div class="row">
                                    @foreach ($camposColores as $campo => $meta)
                                        <div class="col-sm-6">
                                            <div class="color-field-card">
                                                <label for="picker_{{ $campo }}" style="font-size: 12px; font-weight: 600; margin: 0;">
                                                    {{ $meta['label'] }}
                                                </label>
                                                <div class="color-input-group">
                                                    <input type="color"
                                                           id="picker_{{ $campo }}"
                                                           class="color-picker-native"
                                                           value="{{ old($campo, $config->$campo) }}"
                                                           data-target="{{ $campo }}">
                                                    <input type="text"
                                                           id="hex_{{ $campo }}"
                                                           name="{{ $campo }}"
                                                           class="form-control color-hex-input"
                                                           value="{{ old($campo, $config->$campo) }}"
                                                           maxlength="7"
                                                           pattern="^#[0-9A-Fa-f]{6}$"
                                                           required
                                                           data-picker="picker_{{ $campo }}">
                                                </div>
                                                <p class="color-help">{{ $meta['descripcion'] }}</p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="col-md-5">
                                <label style="font-size: 12px; font-weight: 600; margin-bottom: 6px; display: block;">Vista previa en vivo</label>
                                <div class="theme-preview-box">
                                    <div id="previewNavbar" class="preview-navbar" style="background: {{ $config->color_primario }}; color: {{ $config->color_navbar_texto }};">
                                        <div class="preview-navbar-logo">
                                            <img id="previewMiniIcon" src="{{ \App\Models\ConfiguracionSucursal::urlPublica('logo_icono', $sucursal->id) }}" alt="Ícono">
                                            <img id="previewMiniLogo" src="{{ \App\Models\ConfiguracionSucursal::urlPublica('logo_app', $sucursal->id) }}" alt="Logo">
                                        </div>
                                        <span style="font-size: 12px; font-weight: 600;">
                                            <i class="fa fa-user-circle-o"></i> {{ Auth::user()->nombre_usuario }}
                                        </span>
                                    </div>
                                    <div class="preview-body">
                                        <div id="previewSidebar" class="preview-sidebar" style="background: {{ $config->color_sidebar }}; color: {{ $config->color_sidebar_texto }};">
                                            <div id="previewMenuActive" class="preview-menu-item active" style="color: {{ $config->color_primario }};">
                                                <i class="fa fa-plus-square"></i> Consulta
                                            </div>
                                            <div class="preview-menu-item">
                                                <i class="fa fa-users"></i> Pacientes
                                            </div>
                                            <div class="preview-menu-item">
                                                <i class="fa fa-cog"></i> Administración
                                            </div>
                                        </div>
                                        <div class="preview-content">
                                            <div class="preview-card">
                                                <div style="font-weight: 600; font-size: 12px; color: #263238; margin-bottom: 4px;">
                                                    Panel de ejemplo — {{ $sucursal->nombre_sucursal }}
                                                </div>
                                                <div style="font-size: 11px; color: #607d8b; margin-bottom: 6px;">
                                                    Así se verán los botones, etiquetas y paginación.
                                                </div>
                                                <div>
                                                    <span id="previewBtnPrimary" class="preview-btn" style="background: {{ $config->color_primario }};">Primario</span>
                                                    <span id="previewBtnHover" class="preview-btn" style="background: {{ $config->color_primario_hover }};">Hover</span>
                                                    <span id="previewBtnInfo" class="preview-btn" style="background: {{ $config->color_secundario }};">Info</span>
                                                    <span id="previewBtnSuccess" class="preview-btn" style="background: {{ $config->color_exito }};">Éxito</span>
                                                </div>
                                                <div style="margin-top: 6px;">
                                                    <span id="previewBadgePrimary" class="preview-badge" style="background: {{ $config->color_primario }};">Masculino</span>
                                                    <span id="previewBadgeInfo" class="preview-badge" style="background: {{ $config->color_secundario }};">Femenino</span>
                                                    <span id="previewPageActive" class="preview-page-active" style="background: {{ $config->color_exito }};">1</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <p style="font-size: 11px; color: #78909c; margin-top: 8px;">
                                    <i class="fa fa-info-circle"></i> Los cambios se reflejarán en toda la aplicación al presionar <strong>Guardar cambios</strong>.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- 2. LOGOS DE LA APLICACIÓN --}}
        <div class="col-sm-12">
            <div class="panel panel-default card-view brand-section-card">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">
                            <i class="fa fa-picture-o"></i> Logos de la Aplicación
                        </h6>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="row">
                            @foreach ($camposLogosApp as $campo => $meta)
                                @php $esCustom = \App\Models\ConfiguracionSucursal::esPersonalizado($campo, $config); @endphp
                                <div class="col-md-4 col-sm-6">
                                    <div class="asset-card">
                                        <div class="asset-header">
                                            <p class="asset-title">{{ $meta['label'] }}</p>
                                            <span class="asset-badge {{ $esCustom ? 'custom' : 'default' }}">
                                                {{ $esCustom ? 'Personalizado' : 'Predeterminado' }}
                                            </span>
                                        </div>
                                        <div class="asset-preview-wrap">
                                            <img id="img_preview_{{ $campo }}" src="{{ \App\Models\ConfiguracionSucursal::urlPublica($campo, $sucursal->id) }}" alt="{{ $meta['label'] }}">
                                        </div>
                                        <p class="asset-desc">
                                            {{ $meta['descripcion'] }}
                                            @if (!empty($meta['recomendacion']))
                                                <br><span style="color:#90a4ae;">{{ $meta['recomendacion'] }}</span>
                                            @endif
                                        </p>
                                        <input type="file"
                                               name="{{ $campo }}"
                                               class="form-control input-sm asset-file-input"
                                               accept="image/png,image/jpeg,image/webp"
                                               data-preview="img_preview_{{ $campo }}"
                                               data-campo="{{ $campo }}">
                                        <div class="asset-actions">
                                            <span style="font-size: 10px; color: #90a4ae;">PNG, JPG o WEBP (máx. 5 MB)</span>
                                            @if ($esCustom)
                                                <button type="button" class="btn-restore-link" onclick="restaurarLogo('{{ $campo }}', '{{ $meta['label'] }}')">
                                                    Restaurar
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- 3. PAPELERÍA Y MEMBRETES IMPRESOS --}}
        <div class="col-sm-12">
            <div class="panel panel-default card-view brand-section-card">
                <div class="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">
                            <i class="fa fa-print"></i> Logos y Membretes de Papelería Impresa
                        </h6>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <p style="font-size: 12px; color: #546e7a; margin-bottom: 14px;">
                            Sube las imágenes de fondo/membrete con el logo y datos de <strong>{{ $sucursal->nombre_sucursal }}</strong> para cada documento PDF.
                            Se recomienda mantener las mismas proporciones del formato predeterminado para conservar la alineación de los campos.
                        </p>
                        <div class="row">
                            @foreach ($camposPapeleria as $campo => $meta)
                                @php $esCustom = \App\Models\ConfiguracionSucursal::esPersonalizado($campo, $config); @endphp
                                <div class="col-md-4 col-sm-6">
                                    <div class="asset-card">
                                        <div class="asset-header">
                                            <p class="asset-title">{{ $meta['label'] }}</p>
                                            <span class="asset-badge {{ $esCustom ? 'custom' : 'default' }}">
                                                {{ $esCustom ? 'Personalizado' : 'Predeterminado' }}
                                            </span>
                                        </div>
                                        <div class="asset-preview-wrap papeleria-wrap">
                                            <img id="img_preview_{{ $campo }}" src="{{ \App\Models\ConfiguracionSucursal::urlPublica($campo, $sucursal->id) }}" alt="{{ $meta['label'] }}">
                                        </div>
                                        <p class="asset-desc">{{ $meta['descripcion'] }}</p>
                                        <input type="file"
                                               name="{{ $campo }}"
                                               class="form-control input-sm asset-file-input"
                                               accept="image/png,image/jpeg,image/webp"
                                               data-preview="img_preview_{{ $campo }}"
                                               data-campo="{{ $campo }}">
                                        <div class="asset-actions">
                                            <span style="font-size: 10px; color: #90a4ae;">PNG, JPG o WEBP (máx. 5 MB)</span>
                                            @if ($esCustom)
                                                <button type="button" class="btn-restore-link" onclick="restaurarLogo('{{ $campo }}', '{{ $meta['label'] }}')">
                                                    Restaurar
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-12">
            <div class="sticky-save-bar">
                <span style="font-size: 12px; color: #546e7a;">
                    Editando configuración de: <strong>{{ $sucursal->nombre_sucursal }}</strong>
                </span>
                <button type="submit" class="btn btn-primary btn-compact">
                    <i class="fa fa-save"></i> Guardar cambios
                </button>
            </div>
        </div>
    </form>

    {{-- Formularios ocultos para restaurar colores / logos --}}
    <form id="formRestaurarColores" action="{{ route('sucursal.personalizacion.restaurarColores', ['id' => $sucursal->id]) }}" method="POST" style="display:none;">
        @csrf
    </form>

    <form id="formRestaurarLogo" action="{{ route('sucursal.personalizacion.restaurarLogo', ['id' => $sucursal->id]) }}" method="POST" style="display:none;">
        @csrf
        <input type="hidden" name="campo" id="campoRestaurarLogo" value="">
    </form>
</div>
@endsection

@section('javaScript')
@php
    $__toasts = [];
    if ($errors->has('status')) {
        $__toasts[] = [
            'heading' => 'Éxito',
            'text' => $errors->first('status'),
            'icon' => 'success',
        ];
    }
    if ($errors->has('success')) {
        $__toasts[] = [
            'heading' => 'Éxito',
            'text' => $errors->first('success'),
            'icon' => 'success',
        ];
    }
    if ($errors->has('danger')) {
        $__toasts[] = [
            'heading' => 'Error',
            'text' => $errors->first('danger'),
            'icon' => 'error',
        ];
    }
    $__mensajesValidacion = [];
    foreach ($errors->keys() as $__key) {
        if (!in_array($__key, ['status', 'success', 'danger'], true)) {
            foreach ($errors->get($__key) as $__msg) {
                $__mensajesValidacion[] = $__msg;
            }
        }
    }
    if (count($__mensajesValidacion) > 0) {
        $__toasts[] = [
            'heading' => 'Revisa los datos',
            'text' => $__mensajesValidacion,
            'icon' => 'error',
        ];
    }
@endphp
<script>
    function getColorValue(campo) {
        var el = document.getElementById('hex_' + campo);
        return el ? el.value : '';
    }

    function actualizarVistaPrevia() {
        var primario = getColorValue('color_primario');
        var hover = getColorValue('color_primario_hover');
        var secundario = getColorValue('color_secundario');
        var exito = getColorValue('color_exito');
        var sidebar = getColorValue('color_sidebar');
        var sidebarTexto = getColorValue('color_sidebar_texto');
        var navbarTexto = getColorValue('color_navbar_texto');

        document.getElementById('previewNavbar').style.background = primario;
        document.getElementById('previewNavbar').style.color = navbarTexto;
        document.getElementById('previewSidebar').style.background = sidebar;
        document.getElementById('previewSidebar').style.color = sidebarTexto;
        document.getElementById('previewMenuActive').style.color = primario;
        document.getElementById('previewBtnPrimary').style.background = primario;
        document.getElementById('previewBtnHover').style.background = hover;
        document.getElementById('previewBtnInfo').style.background = secundario;
        document.getElementById('previewBtnSuccess').style.background = exito;
        document.getElementById('previewBadgePrimary').style.background = primario;
        document.getElementById('previewBadgeInfo').style.background = secundario;
        document.getElementById('previewPageActive').style.background = exito;
    }

    function aplicarPreset(btn) {
        var colores = JSON.parse(btn.getAttribute('data-preset'));
        Object.keys(colores).forEach(function(campo) {
            var picker = document.getElementById('picker_' + campo);
            var hex = document.getElementById('hex_' + campo);
            if (picker) picker.value = colores[campo];
            if (hex) hex.value = colores[campo];
        });
        actualizarVistaPrevia();
    }

    function restaurarLogo(campo, label) {
        if (confirm('¿Deseas restaurar "' + label + '" a la imagen predeterminada?')) {
            document.getElementById('campoRestaurarLogo').value = campo;
            document.getElementById('formRestaurarLogo').submit();
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.color-picker-native').forEach(function(picker) {
            picker.addEventListener('input', function() {
                var target = document.getElementById('hex_' + this.getAttribute('data-target'));
                if (target) {
                    target.value = this.value;
                    actualizarVistaPrevia();
                }
            });
        });

        document.querySelectorAll('.color-hex-input').forEach(function(input) {
            input.addEventListener('input', function() {
                var val = this.value.trim();
                if (/^#[0-9A-Fa-f]{6}$/.test(val)) {
                    var picker = document.getElementById(this.getAttribute('data-picker'));
                    if (picker) picker.value = val;
                    actualizarVistaPrevia();
                }
            });
        });

        document.querySelectorAll('.asset-file-input').forEach(function(input) {
            input.addEventListener('change', function() {
                if (!this.files || !this.files[0]) return;
                var previewId = this.getAttribute('data-preview');
                var campo = this.getAttribute('data-campo');
                var reader = new FileReader();
                reader.onload = function(e) {
                    var img = document.getElementById(previewId);
                    if (img) img.src = e.target.result;
                    if (campo === 'logo_app') {
                        document.getElementById('previewMiniLogo').src = e.target.result;
                    }
                    if (campo === 'logo_icono') {
                        document.getElementById('previewMiniIcon').src = e.target.result;
                    }
                };
                reader.readAsDataURL(this.files[0]);
            });
        });

        var toastsPendientes = @json($__toasts);
        if (typeof $.toast === 'function' && toastsPendientes.length > 0) {
            toastsPendientes.forEach(function(item) {
                $.toast({
                    heading: item.heading,
                    text: item.text,
                    position: 'top-right',
                    icon: item.icon,
                    showHideTransition: 'slide',
                    hideAfter: item.icon === 'error' ? 6000 : 4500,
                    stack: 5,
                    loaderBg: item.icon === 'error' ? '#d9534f' : '#2e9e62'
                });
            });
        }
    });
</script>
@endsection
