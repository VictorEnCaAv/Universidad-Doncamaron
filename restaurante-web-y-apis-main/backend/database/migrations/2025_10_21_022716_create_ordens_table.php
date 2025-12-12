<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ordenes', function (Blueprint $table) {
            $table->id('id_comanda'); 
            $table->integer('mesa');
            $table->string('metodo_pago', 30);
            $table->timestamps(); 
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ordenes');
    }
};