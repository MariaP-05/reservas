@extends('adminlte::page')

@section('title', isset($empleado) ? 'Editar empleado' : 'Nuevo empleado')

@section('content_header')
    <h1>Empleados</h1>
@stop

@section('content')
    @php
        $sueldosFormulario = old(
            'sueldos',
            isset($empleado)
                ? $empleado->sueldos->map(function ($sueldo) {
                    return [
                        'monto' => $sueldo->monto,
                        'fecha_desde' => $sueldo->fecha_desde->format('Y-m-d'),
                        'fecha_hasta' => $sueldo->fecha_hasta->format('Y-m-d'),
                    ];
                })->all()
                : [['monto' => '', 'fecha_desde' => '', 'fecha_hasta' => '']],
        );
    @endphp

    <div class="card">
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (isset($empleado))
                <form method="post" action="{{ route('admin.empleados.update', $empleado->id) }}">
                    @method('put')
            @else
                <form method="post" action="{{ route('admin.empleados.store') }}">
            @endif
                @csrf

                @if (isset($empleado))
                    <div class="form-group">
                        <label for="id">Código</label>
                        <input id="id" class="form-control" value="{{ $empleado->id }}" readonly>
                    </div>
                @endif

                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label for="nombre">Nombre</label>
                        <input id="nombre" name="nombre" class="form-control" value="{{ old('nombre', $empleado->nombre ?? '') }}" required maxlength="255">
                    </div>
                    <div class="form-group col-md-4">
                        <label for="telefono">Teléfono</label>
                        <input id="telefono" name="telefono" type="tel" class="form-control" value="{{ old('telefono', $empleado->telefono ?? '') }}" required maxlength="50">
                    </div>
                    <div class="form-group col-md-4">
                        <label for="mail">Mail</label>
                        <input id="mail" name="mail" type="email" class="form-control" value="{{ old('mail', $empleado->mail ?? '') }}" required maxlength="255">
                    </div>
                </div>

                <hr>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="mb-0">Sueldos</h3>
                    <button type="button" class="btn btn-outline-success" id="agregar-sueldo">
                        <i class="fa fa-plus"></i> Agregar sueldo
                    </button>
                </div>
                <p class="text-muted">Cada sueldo define el porcentaje sobre los pagos de reservas y su período de vigencia.</p>

                <div id="sueldos">
                    @foreach ($sueldosFormulario as $indice => $sueldo)
                        <div class="form-row align-items-end sueldo-item">
                            <div class="form-group col-md-4">
                                <label>Porcentaje (%)</label>
                                <input name="sueldos[{{ $indice }}][monto]" type="number" min="0" max="100" step="0.01"
                                    class="form-control" value="{{ $sueldo['monto'] ?? '' }}">
                            </div>
                            <div class="form-group col-md-3">
                                <label>Fecha desde</label>
                                <input name="sueldos[{{ $indice }}][fecha_desde]" type="date" class="form-control"
                                    value="{{ $sueldo['fecha_desde'] ?? '' }}">
                            </div>
                            <div class="form-group col-md-3">
                                <label>Fecha hasta</label>
                                <input name="sueldos[{{ $indice }}][fecha_hasta]" type="date" class="form-control"
                                    value="{{ $sueldo['fecha_hasta'] ?? '' }}">
                            </div>
                            <div class="form-group col-md-2">
                                <button type="button" class="btn btn-outline-danger quitar-sueldo">Quitar</button>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4">
                    <a class="btn btn-outline-danger" href="{{ route('admin.empleados.index') }}">{{ trans('message.close') }}</a>
                    <button type="submit" class="btn btn-outline-primary">{{ trans('message.save') }}</button>
                </div>
            </form>
        </div>
    </div>
@stop

@section('js')
    <script>
        (function () {
            var contenedor = document.getElementById('sueldos');
            var siguienteIndice = {{ count($sueldosFormulario) }};

            document.getElementById('agregar-sueldo').addEventListener('click', function () {
                var fila = document.createElement('div');
                fila.className = 'form-row align-items-end sueldo-item';
                fila.innerHTML =
                    '<div class="form-group col-md-4"><label>Porcentaje (%)</label><input name="sueldos[' + siguienteIndice + '][monto]" type="number" min="0" max="100" step="0.01" class="form-control"></div>' +
                    '<div class="form-group col-md-3"><label>Fecha desde</label><input name="sueldos[' + siguienteIndice + '][fecha_desde]" type="date" class="form-control"></div>' +
                    '<div class="form-group col-md-3"><label>Fecha hasta</label><input name="sueldos[' + siguienteIndice + '][fecha_hasta]" type="date" class="form-control"></div>' +
                    '<div class="form-group col-md-2"><button type="button" class="btn btn-outline-danger quitar-sueldo">Quitar</button></div>';
                contenedor.appendChild(fila);
                siguienteIndice++;
            });

            contenedor.addEventListener('click', function (event) {
                if (event.target.classList.contains('quitar-sueldo')) {
                    event.target.closest('.sueldo-item').remove();
                }
            });
        })();
    </script>
@stop
