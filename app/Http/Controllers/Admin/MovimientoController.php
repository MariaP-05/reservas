<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Movimiento;
use App\Models\Categoria;
use App\Models\Forma_pago;
use App\Models\Reserva;
use App\Models\Empleado;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;


class MovimientoController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'id_empleados' => ['nullable', 'array'],
            'id_empleados.*' => ['integer', 'exists:empleados,id'],
        ]);

        $movimientos = Movimiento::search($request)->get();

        //calculamos el saldo segun la busqueda
        $movimientos_egreso = Movimiento::search($request)->where('tipo_movimiento', 'Egreso')
            ->where('moneda', 'Pesos')->sum('importe');
        $movimientos_ingreso = Movimiento::search($request)->where('tipo_movimiento', 'Ingreso')
            ->where('moneda', 'Pesos')->sum('importe');
        $saldo = $movimientos_ingreso -  $movimientos_egreso;
        //number_format es la funcion para dar formato de numero a una variable: 
        //entonces se describe (variable,cantidad de decimales, separador de decimales, separador de miles)
        $saldo = '$ ' . number_format($saldo, 2, ',', '.');
        $movimientos_ingreso = '$ ' . number_format($movimientos_ingreso, 2, ',', '.');
        $movimientos_egreso = '$ ' . number_format($movimientos_egreso, 2, ',', '.');

        $movimientos_egreso_dolar = Movimiento::search($request)->where('tipo_movimiento', 'Egreso')
            ->where('moneda', 'Dolares')->sum('importe');
        $movimientos_ingreso_dolar = Movimiento::search($request)->where('tipo_movimiento', 'Ingreso')
            ->where('moneda', 'Dolares')->sum('importe');
        $saldo_dolar = $movimientos_ingreso_dolar -  $movimientos_egreso_dolar;
        //number_format es la funcion para dar formato de numero a una variable: 
        //entonces se describe (variable,cantidad de decimales, separador de decimales, separador de miles)
        $saldo_dolar = '$ ' . number_format($saldo_dolar, 2, ',', '.');
        $movimientos_ingreso_dolar = '$ ' . number_format($movimientos_ingreso_dolar, 2, ',', '.');
        $movimientos_egreso_dolar = '$ ' . number_format($movimientos_egreso_dolar, 2, ',', '.');


        //ponemos las fechas filtradas para que se muestren en el buscador
        $fecha_desde = null;

        if (isset($request->fec_desde)) {
            $fecha_desde = $request->fec_desde;
        }
        $fecha_hasta = null;

        if (isset($request->fec_hasta)) {
            $fecha_hasta = $request->fec_hasta;
        }

        //buscar categorias
        //en la vista se mostrara el select con las categorias
        $categorias = Categoria::orderBy('denominacion')->pluck('denominacion', 'id')->all();
        $categorias = array('' => trans('message.select')) + $categorias;

        if (isset($request->id_categoria)) {
            $id_categoria = $request->id_categoria;
        } else {
            $id_categoria = null;
        }

        //buscar usuarios
        //en la vista se mostrara el select con los usuarios 
        $usuarios = User::orderBy('name')->pluck('name', 'id')->all();
        $usuarios = array('' => trans('message.select')) + $usuarios;
        $empleados = Empleado::orderBy('nombre')->pluck('nombre', 'id')->all();
        $id_empleados = $request->input('id_empleados', []);

        if (isset($request->id_usuario)) {
            $id_usuario = $request->id_usuario;
        } else {
            $id_usuario = null;
        }

        if (isset($request->estado)) {
            $estado = $request->estado;
        } else {
            $estado = null;
        }

        return view('admin.movimientos.index', compact(
            'saldo',
            'saldo_dolar','movimientos_ingreso',
            'movimientos_egreso','movimientos_ingreso_dolar',
            'movimientos_egreso_dolar',
            'movimientos',
            'fecha_desde',
            'fecha_hasta',
            'categorias',
            'id_categoria',
            'usuarios',
            'id_usuario',
            'empleados',
            'id_empleados',
            'estado'
        ));
    }

    public function create()
    {
        $usuarios = User::orderBy('name')->pluck('name', 'id')->all();
        $usuarios = array('' => trans('message.select')) + $usuarios;

        $categorias = Categoria::orderBy('denominacion')->pluck('denominacion', 'id')->all();
        $categorias = array('' => trans('message.select')) + $categorias;

        return view('admin.movimientos.edit', compact('usuarios', 'categorias'));
    }

    public function store(Request $request)
    {
        try {
            if ($request->cuotas > 1) {
                $valor_cuota = $request->importe / $request->cuotas;
                for ($i = 0; $i < $request->cuotas; $i++) {
                    $movimientos = new Movimiento($request->all());
                    $movimientos->denominacion = $request->denominacion . ' - Cuota ' . ($i + 1) . '/' . $request->cuotas;
                    $movimientos->fecha = Carbon::parse($request->fecha)->addMonths($i)->format('Y-m-d');
                    $movimientos->importe = $valor_cuota;
                    $movimientos->save();
                }
            } else {
                $movimientos = new Movimiento($request->all());
                $movimientos->save();
            }
            return redirect()->route('admin.movimientos.index')->with('success', trans('message.successaction'));
        } catch (QueryException  $ex) {
            return redirect()->route('admin.movimientos.index')->with('error', $ex->getMessage());
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id) {}

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $movimiento = Movimiento::findOrFail($id);

        $usuarios = User::orderBy('name')->pluck('name', 'id')->all();
        $usuarios = array('' => trans('message.select')) + $usuarios;

        $categorias = Categoria::orderBy('denominacion')->pluck('denominacion', 'id')->all();
        $categorias = array('' => trans('message.select')) + $categorias;

        return view('admin.movimientos.edit', compact('movimiento', 'usuarios', 'categorias'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        try {
            $movimiento = Movimiento::findOrFail($id);

            $movimiento->denominacion = ucwords(strtolower($request->denominacion));
            $movimiento->fecha = $request->fecha;
            $movimiento->importe = $request->importe;
            $movimiento->tipo_movimiento = ucwords(strtolower($request->tipo_movimiento));
            $movimiento->id_usuario = $request->id_usuario;
            $movimiento->id_categoria = $request->id_categoria;
            $movimiento->estado = $request->estado;
            $movimiento->moneda = $request->moneda;
            $movimiento->forma_pago = ucwords(strtolower($request->forma_pago));
            $movimiento->observaciones = $request->observaciones;

            $movimiento->save();

            return redirect()->route('admin.movimientos.index')->with('success', trans('message.successaction'));
        } catch (QueryException  $ex) {
            return redirect()->route('admin.movimientos.index')->with('error', $ex->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $id)
    {
        try {
            Movimiento::destroy($id);

            return redirect()->route('admin.movimientos.index')->with('success', trans('message.successaction'));
        } catch (QueryException  $ex) {
            //session()->flash('alert-danger', $ex->getMessage());
            return redirect()->route('admin.movimientos.index')->with('error', $ex->getMessage());
        }
    }

    public function impactar_pago($id)
    {
        $reserva = Reserva::findOrFail($id);

        if ($reserva->valor > 0) {
            $movimiento = Movimiento::where('observaciones', 'Pago de reserva N° ' . $reserva->id)->first();
            if (!$movimiento) {
                if ($reserva->id_estado_reserva == 5) {
                    $importeImpactado = $reserva->valor - $reserva->senia;
                } else {
                    $importeImpactado = $reserva->valor;
                }

                DB::transaction(function () use ($reserva, $importeImpactado) {
                    $movimiento = new Movimiento();
                    $nombreCliente = isset($reserva->Cliente) ? ' - ' . $reserva->Cliente->nombre : '';
                    $movimiento->denominacion = 'Pago de reserva N° ' . $reserva->id . $nombreCliente;
                    $movimiento->fecha = Carbon::now()->format('Y-m-d');
                    $movimiento->importe = $importeImpactado;
                    $movimiento->tipo_movimiento = 'Ingreso';
                    $movimiento->id_usuario = auth()->user()->id;
                    $movimiento->id_categoria = 1;
                    $movimiento->estado = 'Saldado';
                    $movimiento->forma_pago = isset($reserva->Forma_pago) ? $reserva->Forma_pago->denominacion : 'Efectivo';
                    $movimiento->observaciones = 'Pago de reserva N° ' . $reserva->id;
                    $movimiento->moneda = $reserva->moneda;
                    $movimiento->save();

                    $this->crearEgresosPorSueldos($reserva, $importeImpactado, 'Pago');

                    if ($reserva->id_estado_reserva != 6) {
                        $reserva->id_estado_reserva = 2;
                    }

                    $reserva->save();
                });
            }
        }

        return redirect()->route('admin.reservas.index')->with('success');
    }


    public function impactar_seña($id)
    {
        $reserva = Reserva::findOrFail($id);

        if ($reserva->valor > 0) {
            $movimiento = Movimiento::where('observaciones', 'Pago de reserva N° ' . $reserva->id)
                ->orWhere('observaciones', 'Seña de reserva N° ' . $reserva->id)
                ->first();
            if (!$movimiento && $reserva->senia > 0) {
                DB::transaction(function () use ($reserva) {
                    $movimiento = new Movimiento();
                    $nombreCliente = isset($reserva->Cliente) ? ' - ' . $reserva->Cliente->nombre : '';
                    $movimiento->denominacion = 'Seña de reserva N° ' . $reserva->id . $nombreCliente;
                    $movimiento->fecha = Carbon::now()->format('Y-m-d');
                    $movimiento->importe = $reserva->senia;
                    $movimiento->tipo_movimiento = 'Ingreso';
                    $movimiento->id_usuario = auth()->user()->id;
                    $movimiento->id_categoria = 1;
                    $movimiento->estado = 'Saldado';
                    $movimiento->forma_pago = isset($reserva->Forma_pago) ? $reserva->Forma_pago->denominacion : 'Efectivo';
                    $movimiento->observaciones = 'Seña de reserva N° ' . $reserva->id;
                    $movimiento->moneda = $reserva->moneda;
                    $movimiento->save();

                    $this->crearEgresosPorSueldos($reserva, $reserva->senia, 'Seña');

                    $reserva->id_estado_reserva = 5;
                    $reserva->save();
                });
            }
        }

        return redirect()->back()->with('success');
    }

    private function crearEgresosPorSueldos(Reserva $reserva, $importeImpactado, string $tipoImpacto): void
    {
        $fechaReserva = $reserva->getRawOriginal('fecha_desde');

        $empleados = Empleado::whereHas('sueldos', function ($query) use ($fechaReserva) {
            $query->whereDate('fecha_desde', '<=', $fechaReserva)
                ->whereDate('fecha_hasta', '>=', $fechaReserva);
        })->with(['sueldos' => function ($query) use ($fechaReserva) {
            $query->whereDate('fecha_desde', '<=', $fechaReserva)
                ->whereDate('fecha_hasta', '>=', $fechaReserva)
                ->reorder('fecha_desde', 'desc');
        }])->get();

        if ($empleados->isEmpty()) {
            return;
        }

        $categoriaSueldo = Categoria::firstOrCreate(['denominacion' => 'Sueldo']);
        $nombreCliente = isset($reserva->Cliente) ? ' - ' . $reserva->Cliente->nombre : '';

        foreach ($empleados as $empleado) {
            $sueldo = $empleado->sueldos->first();
            $denominacion = 'Sueldo ' . $empleado->nombre . ' - ' . $tipoImpacto . ' de reserva N° ' . $reserva->id . $nombreCliente;

            if (!$sueldo || Movimiento::where('denominacion', $denominacion)->where('tipo_movimiento', 'Egreso')->exists()) {
                continue;
            }

            $porcentaje = (float) $sueldo->monto;
            $importe = round((float) $importeImpactado * $porcentaje / 100, 2);

            $egreso = new Movimiento();
            $egreso->denominacion = $denominacion;
            $egreso->fecha = Carbon::now()->format('Y-m-d');
            $egreso->importe = $importe;
            $egreso->tipo_movimiento = 'Egreso';
            $egreso->id_usuario = auth()->user()->id;
            $egreso->id_categoria = $categoriaSueldo->id;
            $egreso->estado = 'Pendiente';
            $egreso->forma_pago = isset($reserva->Forma_pago) ? $reserva->Forma_pago->denominacion : 'Efectivo';
            $egreso->observaciones = 'Sueldo ' . $porcentaje . '% de ' . $tipoImpacto . ' de reserva N° ' . $reserva->id;
            $egreso->moneda = $reserva->moneda;
            $egreso->save();
        }
    }
}
