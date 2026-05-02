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
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string("name");
            $table->string("image_url");
            $table->enum("city", ["Jakarta", "Yogyakarta", "Semarang", "Kendal"]);
            $table->enum("type", ["3k", "5k", "10k", "Half Maraton", "Full Maraton"]);
            $table->date("date");
            $table->integer("amount");
            $table->integer("quota");
            $table->string("description");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
