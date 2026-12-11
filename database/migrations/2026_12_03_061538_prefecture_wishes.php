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
        Schema::create('prefecture_wishes', function (Blueprint $table) {
            $table->id();
            $table->string('body', 100);
            $table->foreignId('prefecture_id')
                ->constrained()
                ->cascadeOnDelete();
            $table->boolean('isdone')->default(false);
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
