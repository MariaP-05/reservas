<?php

//use App\Http\Controllers\Admin\PacienteController;

use App\Models\Historia_clinica;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Auth::routes();

Route::get('/', function(){
    return redirect()->route('login');
    
});
//se agrega una ruta cuando hay un boton que tiene una funcion en la controladora. sirve para conectar la controladora(dando funcion) con la vista.
Route::resource('admin/users', App\Http\Controllers\Admin\UserController::class)->names('admin.users')->middleware('auth');
Route::resource('admin/clientes', App\Http\Controllers\Admin\ClienteController::class)->names('admin.clientes')->middleware('auth');
Route::resource('admin/empleados', App\Http\Controllers\Admin\EmpleadoController::class)->except(['show'])->names('admin.empleados')->middleware('auth');
Route::resource('admin/cabanias', App\Http\Controllers\Admin\CabaniaController::class)->names('admin.cabanias')->middleware('auth');
Route::resource('admin/precios', App\Http\Controllers\Admin\PrecioController::class)->names('admin.precios')->middleware('auth');
Route::resource('admin/caracteristicas', App\Http\Controllers\Admin\CaracteristicaController::class)->names('admin.caracteristicas')->middleware('auth');
Route::get('admin/cabanias/delete_caract/{id}', [App\Http\Controllers\Admin\CabaniaController::class, 'delete_caract'] )->name('admin.cabanias.delete_caract')->middleware('auth');
Route::resource('admin/tareas', App\Http\Controllers\Admin\TareaController::class)->names('admin.tareas')->middleware('auth');
Route::resource('admin/movimientos', App\Http\Controllers\Admin\MovimientoController::class)->names('admin.movimientos')->middleware('auth');
Route::resource('admin/categorias', App\Http\Controllers\Admin\CategoriaController::class)->names('admin.categorias')->middleware('auth');
 
Route::get('admin/reservas/get/{id?}', [App\Http\Controllers\Admin\ReservaController::class, 'get'] )->name('admin.reservas.get')->middleware('auth');
Route::get('admin/movimientos/impactar_pago/{id?}', [App\Http\Controllers\Admin\MovimientoController::class, 'impactar_pago'] )->name('admin.movimientos.impactar_pago')->middleware('auth');
Route::get('admin/movimientos/impactar_seña/{id?}', [App\Http\Controllers\Admin\MovimientoController::class, 'impactar_seña'] )->name('admin.movimientos.impactar_seña')->middleware('auth');

 Route::get('admin/reservas/calendario_old', [App\Http\Controllers\Admin\ReservaController::class, 'calendario_old'] )->name('admin.reservas.calendario_old')->middleware('auth');
 Route::get('admin/reservas/export/{id}/{mode}', [App\Http\Controllers\Admin\ReservaController::class, 'export'] )->name('admin.reservas.export')->middleware('auth');

Route::get('admin/reservas/calendario', [App\Http\Controllers\Admin\ReservaController::class, 'calendario'] )->name('admin.reservas.calendario')->middleware('auth');
Route::get('admin/tareas/delete_ho/{id}', [App\Http\Controllers\Admin\TareaController::class, 'delete_ho'] )->name('admin.tareas.delete_ho')->middleware('auth');

Route::get('admin/reservas/create_fecha/{id_cabania}/{fecha}/{fecha_hasta}', [App\Http\Controllers\Admin\ReservaController::class, 'create_fecha'] )->name('admin.reservas.create_fecha')->middleware('auth');

Route::get('admin/reservas/calendario_io', [App\Http\Controllers\Admin\ReservaController::class, 'calendario_io'] )->name('admin.reservas.calendario_io')->middleware('auth');
Route::get('admin/reservas/fullcalendarAjax', [App\Http\Controllers\Admin\ReservaController::class, 'fullcalendarAjax'] )->name('admin.reservas.fullcalendarAjax')->middleware('auth');

Route::get('admin/reservas/CambiarEstado/{id}/{estado}', [App\Http\Controllers\Admin\ReservaController::class, 'CambiarEstado'] )->name('admin.reservas.CambiarEstado')->middleware('auth');

Route::get('admin/reservas/fullcalendar', [App\Http\Controllers\Admin\ReservaController::class, 'fullcalendar'] )->name('admin.reservas.fullcalendar')->middleware('auth');
Route::get('admin/reservas/create_factura/{id}/{id_prestador}', [App\Http\Controllers\Admin\ReservaController::class, 'create_factura'] )->name('admin.reservas.create_factura')->middleware('auth');

Route::resource('admin/reservas', App\Http\Controllers\Admin\ReservaController::class)->names('admin.reservas')->middleware('auth');
Route::get('admin/clientes/archivos/{id}', [App\Http\Controllers\Admin\ClienteController::class, 'archivos'] )->name('admin.clientes.archivos')->middleware('auth');
Route::get('admin/reservas/archivos/{id}/archivo/{filename}', [App\Http\Controllers\Admin\ReservaController::class, 'mostrarArchivo'])->name('admin.reservas.archivo')->middleware('auth');
Route::get('admin/reservas/archivos/{id}', [App\Http\Controllers\Admin\ReservaController::class, 'archivos'] )->name('admin.reservas.archivos')->middleware('auth');
Route::resource('admin/cotizaciones_monedas', App\Http\Controllers\Admin\CotizacionMonedaController::class)->names('admin.cotizaciones_monedas')->middleware('auth');

/*
Route::post('admin/pacientes/store_files_contenedor_files/{id}/{i}', [App\Http\Controllers\Admin\PacienteController::class],'store_files_contenedor_files')->name('admin.pacientes.store_files_contenedor_files');
Route::get('admin/pacientes/delete_file/{id}/{file_name}', [App\Http\Controllers\Admin\PacienteController::class, 'delete_file'] )->name('admin.pacientes.delete_file')->middleware('auth');
Route::get('admin/pacientes/delete_hc/{id}', [App\Http\Controllers\Admin\PacienteController::class, 'delete_hc'] )->name('admin.pacientes.delete_hc')->middleware('auth');


Route::get('admin/pacientes/archivos/{id}', [App\Http\Controllers\Admin\PacienteController::class, 'archivos'] )->name('admin.pacientes.archivos')->middleware('auth');
Route::resource('admin/pacientes', App\Http\Controllers\Admin\PacienteController::class)->names('admin.pacientes')->middleware('auth');

Route::resource('admin/turnos', App\Http\Controllers\Admin\TurnoController::class)->names('admin.turnos')->middleware('auth');
Route::resource('admin/profesionales', App\Http\Controllers\Admin\ProfesionalController::class)->names('admin.profesionales')->middleware('auth');
Route::resource('admin/especialidades', App\Http\Controllers\Admin\EspecialidadController::class)->names('admin.especialidades')->middleware('auth');
Route::resource('admin/instituciones', App\Http\Controllers\Admin\InstitucionController::class)->names('admin.instituciones')->middleware('auth');
Route::resource('admin/obras_sociales', App\Http\Controllers\Admin\Obra_socialController::class)->names('admin.obras_sociales')->middleware('auth');
Route::resource('admin/tipos_turno', App\Http\Controllers\Admin\TipoTurnoController::class)->names('admin.tipos_turno')->middleware('auth');
Route::resource('admin/contactos', App\Http\Controllers\Admin\ContactoController::class)->names('admin.contactos')->middleware('auth');
Route::get('admin/turnos/cambiar_estado/{id}/{id_estado}', [App\Http\Controllers\Admin\TurnoController::class, 'cambiar_estado'] )->name('admin.turnos.cambiar_estado')->middleware('auth');

Route::get('admin/contactos/index_2/{id}', [App\Http\Controllers\Admin\ContactoController::class, 'index_2'] )->name('admin.contactos.index_2')->middleware('auth');
Route::get('admin/contactos/create_2/{id}', [App\Http\Controllers\Admin\ContactoController::class, 'create_2'] )->name('admin.contactos.create_2')->middleware('auth');
*/Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home')->middleware('auth');
