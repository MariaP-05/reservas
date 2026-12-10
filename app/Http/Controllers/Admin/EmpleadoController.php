<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Empleado;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class EmpleadoController extends Controller
{
    public function index()
    {
        $empleados = Empleado::with('sueldos')->orderBy('nombre')->get();

        return view('admin.empleados.index', compact('empleados'));
    }

    public function create()
    {
        return view('admin.empleados.edit');
    }

    public function store(Request $request)
    {
        $datos = $this->validarDatos($request);

        DB::transaction(function () use ($datos) {
            $empleado = Empleado::create([
                'nombre' => $datos['nombre'],
                'telefono' => $datos['telefono'],
                'mail' => strtolower($datos['mail']),
            ]);

            $empleado->sueldos()->createMany($datos['sueldos']);
        });

        return redirect()->route('admin.empleados.index')->with('success', trans('message.successaction'));
    }

    public function edit($id)
    {
        $empleado = Empleado::with('sueldos')->findOrFail($id);

        return view('admin.empleados.edit', compact('empleado'));
    }

    public function update(Request $request, $id)
    {
        $empleado = Empleado::findOrFail($id);
        $datos = $this->validarDatos($request);

        DB::transaction(function () use ($empleado, $datos) {
            $empleado->update([
                'nombre' => $datos['nombre'],
                'telefono' => $datos['telefono'],
                'mail' => strtolower($datos['mail']),
            ]);

            $empleado->sueldos()->delete();
            $empleado->sueldos()->createMany($datos['sueldos']);
        });

        return redirect()->route('admin.empleados.index')->with('success', trans('message.successaction'));
    }

    public function destroy($id)
    {
        Empleado::findOrFail($id)->delete();

        return redirect()->route('admin.empleados.index')->with('success', trans('message.successaction'));
    }

    private function validarDatos(Request $request): array
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'telefono' => ['required', 'string', 'max:50'],
            'mail' => ['required', 'email', 'max:255'],
            'sueldos' => ['nullable', 'array'],
            'sueldos.*' => ['array'],
        ]);

        $sueldos = array_filter($datos['sueldos'] ?? [], function ($sueldo) {
            return count(array_filter($sueldo, function ($valor) {
                return $valor !== null && $valor !== '';
            })) > 0;
        });

        $datos['sueldos'] = Validator::make(
            ['sueldos' => $sueldos],
            [
                'sueldos.*.monto' => ['required', 'numeric', 'min:0', 'max:100'],
                'sueldos.*.fecha_desde' => ['required', 'date'],
                'sueldos.*.fecha_hasta' => ['required', 'date', 'after_or_equal:sueldos.*.fecha_desde'],
            ]
        )->validate()['sueldos'] ?? [];

        return $datos;
    }
}
