@php
    $__favicon = \App\Models\ConfiguracionSucursal::faviconInfo();
@endphp
<!-- Favicon -->
<link rel="shortcut icon" href="{{ $__favicon['url'] }}" type="{{ $__favicon['type'] }}">
<link rel="icon" href="{{ $__favicon['url'] }}" type="{{ $__favicon['type'] }}">
<link rel="apple-touch-icon" href="{{ $__favicon['url'] }}">
