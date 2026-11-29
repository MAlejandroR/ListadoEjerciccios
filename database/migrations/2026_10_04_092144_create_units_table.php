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
        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->integer('number');
            $table->string('folder_name')->nullable();
            $table->text('description')->nullable();
            $table->boolean('show_in_list')->default(true);
            $table->string('icon')->nullable();
            $table->foreignId('parent_id')
                ->nullable()
                ->constrained("units")
                ->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('units');
    }
};
