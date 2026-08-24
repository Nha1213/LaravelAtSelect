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
        Schema::create('categories', function (Blueprint $table) {
            $table->tinyIncrements('id');
            $table->string('category_name')->unique()->index();
            $table->tinyInteger('parent_id')->unsigned();
            $table->tinyInteger('level');
            $table->string('description')->nullable();
            $table->tinyInteger('is_publish')->default(1);
            $table->tinyInteger('is_trash')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
