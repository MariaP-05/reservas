<?php

namespace Tests\Feature;

use App\Models\Empleado;
use App\Models\Estado_reserva;
use App\Models\Movimiento;
use App\Models\Reserva;
use App\Models\Cliente;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MovimientoEmpleadoTest extends TestCase
{
    use RefreshDatabase;

    public function test_impactar_senia_y_pago_crea_un_egreso_por_empleado_con_sueldo_vigente(): void
    {
        $this->actingAs(User::factory()->create());

        foreach (range(1, 5) as $estado) {
            Estado_reserva::create(['denominacion' => 'Estado ' . $estado]);
        }

        $ana = Empleado::create([
            'nombre' => 'Ana',
            'telefono' => '123',
            'mail' => 'ana@example.com',
        ]);
        $ana->sueldos()->create([
            'monto' => 10.5,
            'fecha_desde' => '2026-06-01',
            'fecha_hasta' => '2026-06-30',
        ]);

        $beatriz = Empleado::create([
            'nombre' => 'Beatriz',
            'telefono' => '456',
            'mail' => 'beatriz@example.com',
        ]);
        $beatriz->sueldos()->create([
            'monto' => 5,
            'fecha_desde' => '2026-06-15',
            'fecha_hasta' => '2026-06-15',
        ]);

        $carlos = Empleado::create([
            'nombre' => 'Carlos',
            'telefono' => '789',
            'mail' => 'carlos@example.com',
        ]);
        $carlos->sueldos()->create([
            'monto' => 20,
            'fecha_desde' => '2026-06-16',
            'fecha_hasta' => '2026-07-15',
        ]);

        $cliente = Cliente::create(['nombre' => 'Cliente de Prueba']);
        $reserva = Reserva::create([
            'id_estado_reserva' => 1,
            'id_cliente' => $cliente->id,
            'fecha_desde' => '2026-06-15',
            'fecha_hasta' => '2026-06-16',
            'fecha_reserva' => '2026-01-15',
            'valor' => 2000,
            'senia' => 500,
            'moneda' => 'Pesos',
        ]);

        $this->get(route('admin.movimientos.impactar_seña', $reserva->id))->assertRedirect();
        $this->get(route('admin.movimientos.impactar_seña', $reserva->id))->assertRedirect();

        $this->assertDatabaseHas('movimientos', [
            'denominacion' => 'Seña de reserva N° ' . $reserva->id . ' - Cliente de Prueba',
        ]);
        $this->assertDatabaseHas('movimientos', [
            'denominacion' => 'Sueldo Ana - Seña de reserva N° ' . $reserva->id . ' - Cliente de Prueba',
        ]);
        $this->assertSame(2, Movimiento::where('tipo_movimiento', 'Egreso')->count());
        $this->assertSame(2, Movimiento::where('tipo_movimiento', 'Egreso')->where('estado', 'Pendiente')->count());
        $this->assertDatabaseHas('categorias_movimiento', ['denominacion' => 'Sueldo']);
        $this->assertSame(
            'Sueldo',
            Movimiento::where('denominacion', 'like', 'Sueldo Ana%')->first()->Categoria->denominacion
        );
        $this->assertEquals(52.5, (float) Movimiento::where('denominacion', 'like', 'Sueldo Ana%')->value('importe'));
        $this->assertEquals(25, (float) Movimiento::where('denominacion', 'like', 'Sueldo Beatriz%')->value('importe'));
        $this->assertDatabaseMissing('movimientos', ['denominacion' => 'Sueldo Carlos - Seña de reserva N° ' . $reserva->id]);

        $this->get(route('admin.movimientos.impactar_pago', $reserva->id))->assertRedirect();
        $this->get(route('admin.movimientos.impactar_pago', $reserva->id))->assertRedirect();

        $this->assertDatabaseHas('movimientos', [
            'denominacion' => 'Pago de reserva N° ' . $reserva->id . ' - Cliente de Prueba',
        ]);
        $this->assertDatabaseHas('movimientos', [
            'denominacion' => 'Sueldo Ana - Pago de reserva N° ' . $reserva->id . ' - Cliente de Prueba',
        ]);
        $this->assertSame(4, Movimiento::where('tipo_movimiento', 'Egreso')->count());
        $this->assertEquals(
            157.5,
            (float) Movimiento::where('denominacion', 'like', 'Sueldo Ana - Pago%')->value('importe')
        );
        $this->assertEquals(
            75,
            (float) Movimiento::where('denominacion', 'like', 'Sueldo Beatriz - Pago%')->value('importe')
        );
        $this->assertDatabaseMissing('movimientos', ['denominacion' => 'Sueldo Carlos - Pago de reserva N° ' . $reserva->id]);
    }

    public function test_buscador_filtra_movimientos_por_uno_o_varios_empleados_en_el_detalle(): void
    {
        $this->actingAs(User::factory()->create());

        $ana = Empleado::create([
            'nombre' => 'Ana',
            'telefono' => '123',
            'mail' => 'ana@example.com',
        ]);
        $beatriz = Empleado::create([
            'nombre' => 'Beatriz',
            'telefono' => '456',
            'mail' => 'beatriz@example.com',
        ]);

        Movimiento::create([
            'denominacion' => 'Sueldo Ana - Pago de reserva N° 1',
            'fecha' => '2026-06-15',
            'importe' => 50,
            'tipo_movimiento' => 'Egreso',
        ]);
        Movimiento::create([
            'denominacion' => 'Sueldo Beatriz - Pago de reserva N° 1',
            'fecha' => '2026-06-15',
            'importe' => 75,
            'tipo_movimiento' => 'Egreso',
        ]);

        $this->get(route('admin.movimientos.index', ['id_empleados' => [$ana->id]]))
            ->assertOk()
            ->assertViewHas('movimientos', function ($movimientos) {
                return $movimientos->count() === 1
                    && $movimientos->first()->denominacion === 'Sueldo Ana - Pago de reserva N° 1';
            });

        $this->get(route('admin.movimientos.index', ['id_empleados' => [$ana->id, $beatriz->id]]))
            ->assertOk()
            ->assertViewHas('movimientos', function ($movimientos) {
                return $movimientos->count() === 2;
            });
    }
}
