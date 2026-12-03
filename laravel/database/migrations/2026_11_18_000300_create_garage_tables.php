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
        Schema::create('clients',function(Blueprint $table) {
            $table->id();
            $table->string('name',100);
            $table->string('phone',16)->unique();
            $table->string('email',120)->nullable();
        });

        Schema::create('cars',function(Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('clients')->restrictOnDelete();
            $table->string('brand',40);
            $table->string('model',60);
            $table->string('plate',15)->unique();
            $table->unsignedInteger('year');
            $table->string('vin',17)->nullable()->unique();
        });

        Schema::create('repairs',function(Blueprint $table) {
            $table->id();
            $table->foreignId('car_id')->constrained('cars')->restrictOnDelete();
            $table->foreignId('service_id')->constrained('services')->restrictOnDelete();
            $table->date('repair_date');
            $table->string('status',20);
            $table->decimal('price',10,2);
            $table->text('notes');
        });

        Schema::create('parts',function(Blueprint $table) {
            $table->id();
            $table->string('name',100);
            $table->string('code',40)->unique();
            $table->decimal('price',10,2);
            $table->unsignedInteger('stock');
        });

        Schema::create('repair_parts',function(Blueprint $table) {
            $table->id();
            $table->foreignId('repair_id')->constrained('repairs')->restrictOnDelete();
            $table->foreignId('part_id')->constrained('parts')->restrictOnDelete();
            $table->unsignedInteger('quantity');
            $table->decimal('price',10,2);
            $table->unique(['repair_id','part_id']);
        });

    }

    /**
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('repair_parts');
        Schema::dropIfExists('parts');
        Schema::dropIfExists('repairs');
        Schema::dropIfExists('cars');
        Schema::dropIfExists('clients');
    }
};
