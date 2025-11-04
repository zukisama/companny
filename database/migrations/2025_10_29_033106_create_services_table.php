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
        Schema::create('services', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('slug')->unique();
            $t->string('icon')->nullable();   // e.g. "wifi", "camera"
            $t->string('thumb')->nullable();  // path gambar kecil
            $t->text('excerpt')->nullable();
            $t->longText('content')->nullable();
            $t->unsignedInteger('order')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
