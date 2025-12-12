<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('empleados', function (Blueprint $table) {
            $table->id('Id_empleado'); // Tu 'Id_empleado ... AUTO_INCREMENT'
            $table->string('nombre_empleado', 50);
            $table->string('correo_empleado', 50);
            $table->string('rfc_empleado', 13);
            $table->string('contraseña_empleado');
            $table->string('celular_empleado', 15)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('empleados');
    }
};