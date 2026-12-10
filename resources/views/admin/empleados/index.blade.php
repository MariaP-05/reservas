@extends('adminlte::page')

@section('title', 'Empleados')

@section('content_header')
    <h1>Empleados</h1>
@stop

@section('content')
    <div class="card">
        <a href="{{ route('admin.empleados.create') }}" title="Crear empleado"
            style="position:fixed;width:60px;height:60px;top:57px;right:40px;background-color:#FFF;color:#25d366;border-radius:50px;text-align:center;font-size:30px;box-shadow:2px 2px 3px #999;z-index:100;"
            onMouseOver="this.style.color='#FFF'; this.style.background='#25d366'"
            onMouseOut="this.style.color='#25d366'; this.style.background='#fff'">
            <i class="fa fa-plus" style="margin-top:16px"></i>
        </a>

        <div class="card-body">
            @include('flash-message')

            <div class="table-responsive">
                <table id="empleados" class="table table-striped">
                    <thead class="bg-secondary text-white">
                        <tr>
                            <th>Nombre</th>
                            <th>Teléfono</th>
                            <th>Mail</th>
                            <th>Sueldos y vigencias</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($empleados as $empleado)
                            <tr>
                                <td>{{ $empleado->nombre }}</td>
                                <td>{{ $empleado->telefono }}</td>
                                <td>{{ $empleado->mail }}</td>
                                <td>
                                    @forelse ($empleado->sueldos as $sueldo)
                                        <div>
                                            {{ number_format($sueldo->monto, 2, ',', '.') }}%
                                            ({{ $sueldo->fecha_desde->format('d/m/Y') }} -
                                            {{ $sueldo->fecha_hasta->format('d/m/Y') }})
                                        </div>
                                    @empty
                                        Sin sueldos cargados
                                    @endforelse
                                </td>
                                <td>
                                    <div class="d-flex">
                                        <a href="{{ route('admin.empleados.edit', $empleado->id) }}"
                                            class="btn btn-outline-primary mr-2" title="Editar empleado">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <form method="post" action="{{ route('admin.empleados.destroy', $empleado->id) }}"
                                            onsubmit="return confirm('¿Eliminar este empleado?')">
                                            @method('delete')
                                            @csrf
                                            <button type="submit" class="btn btn-outline-danger" title="Eliminar empleado">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@stop
