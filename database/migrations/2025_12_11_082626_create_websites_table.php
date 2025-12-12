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
        Schema::create('websites', function (Blueprint $table) {
            
            $table->id();
            $table->integer('user_id');
            $table->string('project_title')->nullable();
            $table->string('department')->nullable();
            $table->string('used_languages')->nullable();
            $table->string('description')->nullable();
            $table->enum('status',['Fully_Completed','Partially_Completed','Not_Completed'])->default('Fully_Completed');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('websites');
    }
};
