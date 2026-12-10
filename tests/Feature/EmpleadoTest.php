<?php

namespace Tests\Feature;

use App\Models\Empleado;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmpleadoTest extends TestCase
{
    use RefreshDatabase;

    public function test_empleado_y_sus_vigencias_salariales_se_pueden_administrar(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post(route('admin.empleados.store'), [
            'nombre' => 'Ana Pérez',
            'telefono' => '123456789',
            'mail' => 'ANA@EXAMPLE.COM',
            'sueldos' => [
                [
                    'monto' => '10.50',
                    'fecha_desde' => '2026-01-01',
                    'fecha_hasta' => '2026-06-30',
                ],
                [
                    'monto' => '12',
                    'fecha_desde' => '2026-07-01',
                    'fecha_hasta' => '2026-12-31',
                ],
            ],
        ])->assertRedirect(route('admin.empleados.index'));

        $empleado = Empleado::where('mail', 'ana@example.com')->firstOrFail();
        $this->assertDatabaseCount('sueldos', 2);
        $this->assertSame('10.50', $empleado->sueldos()->orderBy('fecha_desde')->first()->monto);

        $this->put(route('admin.empleados.update', $empleado), [
            'nombre' => 'Ana Pérez Actualizada',
            'telefono' => '987654321',
            'mail' => 'ana@example.com',
            'sueldos' => [
                [
                    'monto' => '13',
                    'fecha_desde' => '2027-01-01',
                    'fecha_hasta' => '2027-12-31',
                ],
            ],
        ])->assertRedirect(route('admin.empleados.index'));

        $this->assertDatabaseHas('empleados', ['id' => $empleado->id, 'nombre' => 'Ana Pérez Actualizada']);
        $this->assertDatabaseCount('sueldos', 1);
        $this->assertDatabaseHas('sueldos', ['id_empleado' => $empleado->id, 'monto' => '13.00']);

        $this->delete(route('admin.empleados.destroy', $empleado))
            ->assertRedirect(route('admin.empleados.index'));

        $this->assertDatabaseMissing('empleados', ['id' => $empleado->id]);
        $this->assertDatabaseCount('sueldos', 0);
    }

    public function test_sueldo_rechaza_un_periodo_con_fecha_hasta_anterior_a_desde(): void
    {
        $this->actingAs(User::factory()->create());

        $this->from(route('admin.empleados.create'))
            ->post(route('admin.empleados.store'), [
                'nombre' => 'Ana Pérez',
                'telefono' => '123456789',
                'mail' => 'ana@example.com',
                'sueldos' => [
                    [
                        'monto' => '10',
                        'fecha_desde' => '2026-06-01',
                        'fecha_hasta' => '2026-05-31',
                    ],
                ],
            ])
            ->assertSessionHasErrors('sueldos.0.fecha_hasta');

        $this->assertDatabaseCount('empleados', 0);
        $this->assertDatabaseCount('sueldos', 0);
    }
}
