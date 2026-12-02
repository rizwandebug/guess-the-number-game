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
    Schema::table('games', function (Blueprint $table) {
        $table->unsignedInteger('min_number')->default(1);
        $table->unsignedInteger('max_number')->default(50);
        $table->unsignedInteger('secret_number')->change();
    });
}

public function down(): void
{
    Schema::table('games', function (Blueprint $table) {
        $table->dropColumn(['min_number', 'max_number']);
        $table->unsignedTinyInteger('secret_number')->change();
    });
}
};
