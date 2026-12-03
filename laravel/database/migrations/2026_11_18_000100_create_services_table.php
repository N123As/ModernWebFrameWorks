<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * @return void
     */
    public function up(): void
    {
        Schema::create('services',function(Blueprint $table) {
            $table->id();
            $table->string('name',100);
            $table->text('description')->default('');
            $table->decimal('price',10,2);
            $table->unsignedInteger('duration');
        });
    }

    /**
     * @return void
     */
    public function down(): void { Schema::dropIfExists('services'); }
};
