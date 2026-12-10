<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('sueldos', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('id_empleado');
            $table->decimal('monto', 12, 2);
            $table->date('fecha_desde');
            $table->date('fecha_hasta');
            $table->timestamps();

            $table->foreign('id_empleado')
                ->references('id')
                ->on('empleados')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('sueldos');
    }
};
