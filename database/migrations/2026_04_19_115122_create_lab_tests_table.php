<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('lab_tests', function (Blueprint $table) {
        $table->id();
        $table->string('name'); // Blood Test, X-Ray etc
        $table->string('category'); // Radiology, Pathology
        $table->text('description')->nullable();
        $table->decimal('price', 10, 2);
        $table->integer('turnaround_hours')->default(24); // result time
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lab_tests');
    }
};
