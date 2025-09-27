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
        Schema::create('courses', function (Blueprint $table) {
            $table->id(); 
            $table->string('name');
            $table->decimal('price', 8, 2); 
            $table->string('image')->nullable(); 
            $table->text('description')->nullable(); 
            $table->foreignId('instructor_id')->constrained('users')->onDelete('cascade'); 
            $table->float('rating')->default(0);
            $table->integer('number_of_users')->default(0);
            $table->enum('status', ['0','1'])->default('1');
            $table->timestamps(); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
