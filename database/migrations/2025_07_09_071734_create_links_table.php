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
        Schema::create('links', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('department_id'); // Foreign key to departments table
            // Create foreign key constraint
            $table->foreign('department_id')->references('id')->on('departments')->onDelete('cascade');
            $table->string('name')->unique(); // Unique name for the link
            $table->string('url'); // URL of the link
            $table->unsignedBigInteger('created_by')->nullable(); // ID of the user
            $table->unsignedBigInteger('updated_by')->nullable(); // ID of the user
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('links');
    }
};
