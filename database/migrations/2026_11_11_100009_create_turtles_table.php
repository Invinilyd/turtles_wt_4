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
    Schema::create('turtles', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('latin_name');
        $table->string('category');
        $table->text('short_description');
        $table->text('description');
        $table->string('image');
        $table->date('discovery_date')->nullable();
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('turtles');
}
};
