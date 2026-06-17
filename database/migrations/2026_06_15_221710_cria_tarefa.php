<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
            Schema::create('tarefa', function (Blueprint $table) {
            $table->id();

             $table->unsignedBigInteger('categoria_id'); 
             $table->foreign('categoria_id')->references('id')->on('categoria');

            $table->string('titulo', 40);
             $table->string('descricao');
              $table->boolean('realizada');
            $table->timestamps();
             $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
   public function down(): void
{
    Schema::dropIfExists('tarefa');

}
};
