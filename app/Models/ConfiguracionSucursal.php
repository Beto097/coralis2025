<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

class ConfiguracionSucursal extends Model
{
    protected $table = 'configuracion_sucursal';

    protected $fillable = [
        'sucursal_id',
        'color_primario',
        'color_primario_hover',
        'color_secundario',
        'color_exito',
        'color_sidebar',
        'color_sidebar_texto',
        'color_navbar_texto',
        'logo_app',
        'logo_icono',
        'logo_papeleria',
        'papeleria_receta',
        'papeleria_receta_old',
        'papeleria_certificado',
        'papeleria_constancia',
        'papeleria_referencia',
        'papeleria_orden_lab',
        'papeleria_orden_estudio',
    ];

    protected static array $cachePorSucursal = [];
    protected static ?bool $tablaExiste = null;

    public const COLORES_DEFAULT = [
        'color_primario' => '#15c5b8',
        'color_primario_hover' => '#10978d',
        'color_secundario' => '#e11d8e',
        'color_exito' => '#8bc34a',
        'color_sidebar' => '#ffffff',
        'color_sidebar_texto' => '#212121',
        'color_navbar_texto' => '#ffffff',
    ];

    public const LOGOS_DEFAULT = [
        'logo_app' => 'img/logo11.png',
        'logo_icono' => 'img/logo15.png',
        'logo_papeleria' => 'img/logo11.png',
        'papeleria_receta' => 'img/MembreteReceta.png',
        'papeleria_receta_old' => 'img/MembreteRecetaOld.png',
        'papeleria_certificado' => 'img/Certificado.png',
        'papeleria_constancia' => 'img/constancia.png',
        'papeleria_referencia' => 'img/ReferenciaV2.1.png',
        'papeleria_orden_lab' => 'img/MembreteOrdenLab.png',
        'papeleria_orden_estudio' => 'img/MembreteOrdenEst.png',
    ];

    public static function camposColores(): array
    {
        return [
            'color_primario' => [
                'label' => 'Color Primario',
                'descripcion' => 'Barra superior, botones principales, etiquetas primarias y encabezados de PDF.',
                'default' => self::COLORES_DEFAULT['color_primario'],
            ],
            'color_primario_hover' => [
                'label' => 'Primario Hover / Oscuro',
                'descripcion' => 'Estado hover/focus de botones principales, bordes y tonos de énfasis.',
                'default' => self::COLORES_DEFAULT['color_primario_hover'],
            ],
            'color_secundario' => [
                'label' => 'Color Secundario',
                'descripcion' => 'Botones informativos y etiquetas secundarias.',
                'default' => self::COLORES_DEFAULT['color_secundario'],
            ],
            'color_exito' => [
                'label' => 'Color de Éxito / Paginación',
                'descripcion' => 'Botones de edición/confirmación y página activa en tablas.',
                'default' => self::COLORES_DEFAULT['color_exito'],
            ],
            'color_sidebar' => [
                'label' => 'Fondo del Menú Lateral',
                'descripcion' => 'Color de fondo de la barra de navegación izquierda.',
                'default' => self::COLORES_DEFAULT['color_sidebar'],
            ],
            'color_sidebar_texto' => [
                'label' => 'Texto del Menú Lateral',
                'descripcion' => 'Color de enlaces e íconos del menú izquierdo.',
                'default' => self::COLORES_DEFAULT['color_sidebar_texto'],
            ],
            'color_navbar_texto' => [
                'label' => 'Texto de Barra Superior',
                'descripcion' => 'Color de íconos y usuario en la barra superior.',
                'default' => self::COLORES_DEFAULT['color_navbar_texto'],
            ],
        ];
    }

    public static function camposLogosApp(): array
    {
        return [
            'logo_app' => [
                'label' => 'Logo Principal de la Aplicación',
                'descripcion' => 'Se muestra en la barra superior (expandida) y en la pantalla de inicio de sesión.',
                'default' => self::LOGOS_DEFAULT['logo_app'],
                'recomendacion' => 'PNG horizontal transparente (ej. 400×120 px).',
            ],
            'logo_icono' => [
                'label' => 'Logo Compacto / Ícono',
                'descripcion' => 'Se muestra junto al logo principal, al contraer la barra lateral y como favicon en la pestaña del navegador.',
                'default' => self::LOGOS_DEFAULT['logo_icono'],
                'recomendacion' => 'PNG cuadrado transparente (ej. 120×120 px).',
            ],
            'logo_papeleria' => [
                'label' => 'Logo para Papelería Dinámica',
                'descripcion' => 'Se usa en el encabezado del Historial Clínico completo en PDF.',
                'default' => self::LOGOS_DEFAULT['logo_papeleria'],
                'recomendacion' => 'PNG horizontal de alta resolución con fondo transparente o blanco.',
            ],
        ];
    }

    public static function camposPapeleria(): array
    {
        return [
            'papeleria_receta' => [
                'label' => 'Receta Médica',
                'descripcion' => 'Fondo/membrete utilizado en receta simple y receta completa.',
                'default' => self::LOGOS_DEFAULT['papeleria_receta'],
            ],
            'papeleria_receta_old' => [
                'label' => 'Receta Médica (Versión Anterior)',
                'descripcion' => 'Fondo/membrete utilizado en el formato anterior de receta.',
                'default' => self::LOGOS_DEFAULT['papeleria_receta_old'],
            ],
            'papeleria_certificado' => [
                'label' => 'Certificado Médico',
                'descripcion' => 'Fondo/membrete para impresión de certificados de buena salud.',
                'default' => self::LOGOS_DEFAULT['papeleria_certificado'],
            ],
            'papeleria_constancia' => [
                'label' => 'Constancia de Asistencia',
                'descripcion' => 'Fondo/membrete para impresión de constancias de asistencia.',
                'default' => self::LOGOS_DEFAULT['papeleria_constancia'],
            ],
            'papeleria_referencia' => [
                'label' => 'Referencia Médica',
                'descripcion' => 'Fondo/membrete para impresión de referencias a especialistas.',
                'default' => self::LOGOS_DEFAULT['papeleria_referencia'],
            ],
            'papeleria_orden_lab' => [
                'label' => 'Orden de Laboratorio',
                'descripcion' => 'Fondo/membrete para impresión de órdenes de laboratorio.',
                'default' => self::LOGOS_DEFAULT['papeleria_orden_lab'],
            ],
            'papeleria_orden_estudio' => [
                'label' => 'Orden de Estudios',
                'descripcion' => 'Fondo/membrete para impresión de órdenes de estudios médicos.',
                'default' => self::LOGOS_DEFAULT['papeleria_orden_estudio'],
            ],
        ];
    }

    public static function presets(): array
    {
        return [
            'coralis' => [
                'nombre' => 'Coralis Clásico',
                'colores' => self::COLORES_DEFAULT,
            ],
            'azul' => [
                'nombre' => 'Azul Clínico',
                'colores' => [
                    'color_primario' => '#1e6fd9',
                    'color_primario_hover' => '#1552a3',
                    'color_secundario' => '#00a8cc',
                    'color_exito' => '#2e9e62',
                    'color_sidebar' => '#ffffff',
                    'color_sidebar_texto' => '#1f2d3d',
                    'color_navbar_texto' => '#ffffff',
                ],
            ],
            'verde' => [
                'nombre' => 'Verde Salud',
                'colores' => [
                    'color_primario' => '#1f9d6b',
                    'color_primario_hover' => '#16754f',
                    'color_secundario' => '#0ea5a4',
                    'color_exito' => '#65a30d',
                    'color_sidebar' => '#f8fbf9',
                    'color_sidebar_texto' => '#1e3a2f',
                    'color_navbar_texto' => '#ffffff',
                ],
            ],
            'morado' => [
                'nombre' => 'Morado Moderno',
                'colores' => [
                    'color_primario' => '#6d4aff',
                    'color_primario_hover' => '#5131d4',
                    'color_secundario' => '#e11d8e',
                    'color_exito' => '#22a06b',
                    'color_sidebar' => '#ffffff',
                    'color_sidebar_texto' => '#272343',
                    'color_navbar_texto' => '#ffffff',
                ],
            ],
            'oscuro' => [
                'nombre' => 'Corporativo Oscuro',
                'colores' => [
                    'color_primario' => '#263238',
                    'color_primario_hover' => '#161e22',
                    'color_secundario' => '#0097a7',
                    'color_exito' => '#558b2f',
                    'color_sidebar' => '#2f3b42',
                    'color_sidebar_texto' => '#f1f5f9',
                    'color_navbar_texto' => '#ffffff',
                ],
            ],
        ];
    }

    public function sucursal()
    {
        return $this->belongsTo(sucursal::class, 'sucursal_id');
    }

    public static function limpiarCache(?int $sucursalId = null): void
    {
        if ($sucursalId === null) {
            self::$cachePorSucursal = [];
        } else {
            unset(self::$cachePorSucursal[$sucursalId]);
        }
    }

    public static function resolverSucursalId($sucursalId = null): ?int
    {
        if ($sucursalId !== null && $sucursalId !== '') {
            return (int) $sucursalId;
        }
        if (Auth::check() && Auth::user()->sucursal_id) {
            return (int) Auth::user()->sucursal_id;
        }
        $primera = sucursal::where('estado_sucursal', 1)->orderBy('id')->value('id');
        return $primera ? (int) $primera : null;
    }

    public static function obtener($sucursalId = null): self
    {
        $id = self::resolverSucursalId($sucursalId);
        $cacheKey = $id ?? 0;

        if (isset(self::$cachePorSucursal[$cacheKey])) {
            return self::$cachePorSucursal[$cacheKey];
        }

        if (self::$tablaExiste === null) {
            try {
                self::$tablaExiste = Schema::hasTable('configuracion_sucursal');
            } catch (\Throwable $e) {
                self::$tablaExiste = false;
            }
        }

        $config = null;
        if (self::$tablaExiste && $id !== null) {
            $config = self::where('sucursal_id', $id)->first();
        }

        if (!$config) {
            $config = new self(array_merge(
                ['sucursal_id' => $id],
                self::COLORES_DEFAULT
            ));
        } else {
            foreach (self::COLORES_DEFAULT as $campo => $valor) {
                if (empty($config->$campo)) {
                    $config->$campo = $valor;
                }
            }
        }

        self::$cachePorSucursal[$cacheKey] = $config;
        return $config;
    }

    public static function rutaRelativa(string $campo, $sucursalId = null): string
    {
        $default = self::LOGOS_DEFAULT[$campo] ?? 'img/logo11.png';
        $config = self::obtener($sucursalId);
        $personalizada = $config->$campo ?? null;

        if (!empty($personalizada) && File::exists(public_path($personalizada))) {
            return $personalizada;
        }

        // Si pide logo_papeleria y no está personalizado, hereda logo_app si existe
        if ($campo === 'logo_papeleria' && !empty($config->logo_app) && File::exists(public_path($config->logo_app))) {
            return $config->logo_app;
        }

        return $default;
    }

    public static function urlPublica(string $campo, $sucursalId = null): string
    {
        $rel = self::rutaRelativa($campo, $sucursalId);
        $abs = public_path($rel);
        $ver = File::exists($abs) ? File::lastModified($abs) : time();
        return asset($rel) . '?v=' . $ver;
    }

    public static function rutaPublica(string $campo, $sucursalId = null): string
    {
        return public_path(self::rutaRelativa($campo, $sucursalId));
    }

    public static function esPersonalizado(string $campo, ?self $config = null): bool
    {
        if (!$config) {
            return false;
        }
        return !empty($config->$campo) && File::exists(public_path($config->$campo));
    }

    public static function faviconInfo($sucursalId = null): array
    {
        $config = self::obtener($sucursalId);
        if (self::esPersonalizado('logo_icono', $config)) {
            $rel = $config->logo_icono;
            $ext = strtolower(pathinfo($rel, PATHINFO_EXTENSION));
            $mimeMap = [
                'png' => 'image/png',
                'jpg' => 'image/jpeg',
                'jpeg' => 'image/jpeg',
                'webp' => 'image/webp',
                'ico' => 'image/x-icon',
            ];
            return [
                'url' => self::urlPublica('logo_icono', $sucursalId),
                'type' => $mimeMap[$ext] ?? 'image/png',
            ];
        }

        return [
            'url' => asset('favicon.ico'),
            'type' => 'image/x-icon',
        ];
    }
}
