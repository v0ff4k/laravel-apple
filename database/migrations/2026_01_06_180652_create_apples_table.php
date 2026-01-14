<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // database/migrations/..._create_apples_table.php
    public function up()
    {
        Schema::create('apples', function (Blueprint $table) {
            $table->id();
            $table->string('color');
            $table->unsignedInteger('created_at_timestamp');
            $table->unsignedInteger('fell_at_timestamp')->nullable();
            $table->decimal('eaten_percent', 5, 2)->default(0.00);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('apples');
    }
};
