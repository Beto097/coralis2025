<?php

namespace App\Http\Controllers;

use App\Models\ConfiguracionSucursal;
use App\Models\sucursal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class ConfiguracionSucursalController extends Controller
{
    private function tieneAcceso(): bool
    {
        $user = Auth::user();
        if (!$user) {
            return false;
        }
        return $user->accesoRuta('/sucursal/personalizacion') || $user->accesoRuta('/sucursal/update');
    }

    private function eliminarArchivoPersonalizado(?string $rutaRelativa): void
    {
        if (empty($rutaRelativa)) {
            return;
        }
        // Proteger archivos predeterminados: solo borrar archivos dentro de img/sucursales/
        $normalizada = str_replace('\\', '/', $rutaRelativa);
        if (Str::startsWith($normalizada, 'img/sucursales/')) {
            $abs = public_path($normalizada);
            if (File::exists($abs) && File::isFile($abs)) {
                File::delete($abs);
            }
        }
    }

    public function index($id = null)
    {
        if (!Auth::user()) {
            Session::put('url', url()->current());
            return redirect(route('login.index'));
        }

        if (!$this->tieneAcceso()) {
            return redirect()->back()->withErrors(['danger' => 'No tienes acceso a esta función.']);
        }

        $sucursales = Auth::user()->rol->tipo_rol == 1
            ? sucursal::orderBy('id')->get()
            : sucursal::where('estado_sucursal', 1)->orderBy('id')->get();

        if ($sucursales->isEmpty()) {
            return redirect(route('sucursal.index'))->withErrors(['danger' => 'No hay sucursales registradas.']);
        }

        if ($id !== null) {
            $sucursalSeleccionada = sucursal::find($id);
            if (!$sucursalSeleccionada) {
                return redirect(route('sucursal.personalizacion'))->withErrors(['danger' => 'Sucursal no encontrada.']);
            }
        } else {
            $userSucursalId = Auth::user()->sucursal_id;
            $sucursalSeleccionada = $sucursales->firstWhere('id', $userSucursalId) ?? $sucursales->first();
        }

        $config = ConfiguracionSucursal::obtener($sucursalSeleccionada->id);

        return view('sucursal.personalizacion', [
            'sucursales' => $sucursales,
            'sucursal' => $sucursalSeleccionada,
            'config' => $config,
            'camposColores' => ConfiguracionSucursal::camposColores(),
            'camposLogosApp' => ConfiguracionSucursal::camposLogosApp(),
            'camposPapeleria' => ConfiguracionSucursal::camposPapeleria(),
            'presets' => ConfiguracionSucursal::presets(),
        ]);
    }

    public function save(Request $request, $id)
    {
        if (!Auth::user()) {
            Session::put('url', url()->current());
            return redirect(route('login.index'));
        }

        if (!$this->tieneAcceso()) {
            return redirect()->back()->withErrors(['danger' => 'No tienes acceso a esta función.']);
        }

        $sucursal = sucursal::find($id);
        if (!$sucursal) {
            return redirect(route('sucursal.personalizacion'))->withErrors(['danger' => 'Sucursal no encontrada.']);
        }

        $rules = [];
        $colorKeys = array_keys(ConfiguracionSucursal::COLORES_DEFAULT);
        foreach ($colorKeys as $campo) {
            $rules[$campo] = ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'];
        }

        $imageKeys = array_merge(
            array_keys(ConfiguracionSucursal::camposLogosApp()),
            array_keys(ConfiguracionSucursal::camposPapeleria())
        );
        foreach ($imageKeys as $campo) {
            $rules[$campo] = ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:5120'];
        }

        $messages = [
            'regex' => 'El color debe tener formato hexadecimal válido (ejemplo: #15c5b8).',
            'image' => 'El archivo debe ser una imagen válida.',
            'mimes' => 'Solo se permiten imágenes en formato PNG, JPG, JPEG o WEBP.',
            'max' => 'Cada imagen debe pesar como máximo 5 MB.',
        ];

        $request->validate($rules, $messages);

        $config = ConfiguracionSucursal::firstOrNew(['sucursal_id' => $sucursal->id]);
        foreach ($colorKeys as $campo) {
            $config->$campo = strtolower($request->input($campo));
        }

        $destinoRelativo = 'img/sucursales/' . $sucursal->id;
        $destinoAbsoluto = public_path($destinoRelativo);

        foreach ($imageKeys as $campo) {
            if ($request->hasFile($campo)) {
                if (!File::isDirectory($destinoAbsoluto)) {
                    File::makeDirectory($destinoAbsoluto, 0755, true);
                }

                $archivo = $request->file($campo);
                $ext = strtolower($archivo->getClientOriginalExtension());
                $nombreArchivo = $campo . '_' . time() . '_' . Str::random(6) . '.' . $ext;
                $archivo->move($destinoAbsoluto, $nombreArchivo);

                $anterior = $config->$campo;
                $config->$campo = $destinoRelativo . '/' . $nombreArchivo;
                $this->eliminarArchivoPersonalizado($anterior);
            }
        }

        $config->sucursal_id = $sucursal->id;
        $config->save();
        ConfiguracionSucursal::limpiarCache($sucursal->id);

        return redirect(route('sucursal.personalizacion.edit', ['id' => $sucursal->id]))
            ->withErrors(['status' => 'Configuración visual y logos actualizados para la sucursal ' . $sucursal->nombre_sucursal . '.']);
    }

    public function restaurarLogo(Request $request, $id)
    {
        if (!Auth::user()) {
            Session::put('url', url()->current());
            return redirect(route('login.index'));
        }

        if (!$this->tieneAcceso()) {
            return redirect()->back()->withErrors(['danger' => 'No tienes acceso a esta función.']);
        }

        $sucursal = sucursal::find($id);
        if (!$sucursal) {
            return redirect(route('sucursal.personalizacion'))->withErrors(['danger' => 'Sucursal no encontrada.']);
        }

        $campo = $request->input('campo');
        $permitidos = array_keys(ConfiguracionSucursal::LOGOS_DEFAULT);
        if (!in_array($campo, $permitidos, true)) {
            return redirect()->back()->withErrors(['danger' => 'El campo solicitado no es válido.']);
        }

        $config = ConfiguracionSucursal::where('sucursal_id', $sucursal->id)->first();
        if ($config && !empty($config->$campo)) {
            $anterior = $config->$campo;
            $config->$campo = null;
            $config->save();
            $this->eliminarArchivoPersonalizado($anterior);
            ConfiguracionSucursal::limpiarCache($sucursal->id);
        }

        return redirect(route('sucursal.personalizacion.edit', ['id' => $sucursal->id]))
            ->withErrors(['status' => 'Se restauró la imagen predeterminada correctamente.']);
    }

    public function restaurarColores($id)
    {
        if (!Auth::user()) {
            Session::put('url', url()->current());
            return redirect(route('login.index'));
        }

        if (!$this->tieneAcceso()) {
            return redirect()->back()->withErrors(['danger' => 'No tienes acceso a esta función.']);
        }

        $sucursal = sucursal::find($id);
        if (!$sucursal) {
            return redirect(route('sucursal.personalizacion'))->withErrors(['danger' => 'Sucursal no encontrada.']);
        }

        $config = ConfiguracionSucursal::firstOrNew(['sucursal_id' => $sucursal->id]);
        foreach (ConfiguracionSucursal::COLORES_DEFAULT as $campo => $valor) {
            $config->$campo = $valor;
        }
        $config->sucursal_id = $sucursal->id;
        $config->save();
        ConfiguracionSucursal::limpiarCache($sucursal->id);

        return redirect(route('sucursal.personalizacion.edit', ['id' => $sucursal->id]))
            ->withErrors(['status' => 'Se restauró la paleta de colores predeterminada para ' . $sucursal->nombre_sucursal . '.']);
    }
}
