<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detalles_orden', function (Blueprint $table) {
            $table->id('id_detalle'); 
            
            $table->foreignId('orden_id')
                  ->nullable()
                  ->constrained('ordenes', 'id_comanda') 
                  ->nullOnDelete(); 

            $table->foreignId('plato_id')
                  ->nullable()
                  ->constrained('platillos', 'id_platillo') 
                  ->nullOnDelete(); 
            
            $table->integer('cantidad')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detalles_orden');
    }
};