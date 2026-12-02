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
    Schema::create('games', function (Blueprint $table) {
        $table->id();
        $table->unsignedTinyInteger('secret_number');
        $table->unsignedInteger('attempts')->default(0);
        $table->string('status')->default('playing');
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('games');
    }
};
