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
        Schema::create('photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trip_id')
                ->constrained()
                ->cascadeOnDelete();
            $table->foreignId('photo_category_id')
                ->nullable()
                ->constrained()
                ->cascadeOnDelete();
            $table->string('path');
            $table->string('caption', 50)->nullable();
            $table->integer('sort');
            $table->string('index')
                ->nullable(); // 1ならば代表写真
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
