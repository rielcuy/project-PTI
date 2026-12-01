<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shoe_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shoe_id')->constrained('shoes')->cascadeOnDelete();
            $table->string('path'); // contoh: shoes/abc123.jpg (disk "public")
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shoe_photos');
    }
};
