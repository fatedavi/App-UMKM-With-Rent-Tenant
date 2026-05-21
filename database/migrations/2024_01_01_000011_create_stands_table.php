<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stands', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->onDelete('cascade');
            $table->string('nomor', 20);          // e.g. A-01
            $table->enum('status', ['kosong', 'dipesan', 'terisi'])->default('kosong');
            $table->integer('harga')->default(0);
            $table->timestamps();

            $table->unique(['event_id', 'nomor']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stands');
    }
};
