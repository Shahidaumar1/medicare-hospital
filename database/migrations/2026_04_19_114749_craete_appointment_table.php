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
    Schema::create('appointments', function (Blueprint $table) {
        $table->id();
        $table->string('appointment_code')->unique(); // APT-0001
        $table->foreignId('patient_id')->constrained()->onDelete('cascade');
        $table->foreignId('doctor_id')->constrained()->onDelete('cascade');
        $table->date('appointment_date');
        $table->time('appointment_time');
        $table->enum('type', ['online', 'physical'])->default('physical');
        $table->enum('status', ['pending','confirmed','completed','cancelled'])->default('pending');
        $table->text('symptoms')->nullable();
        $table->text('notes')->nullable();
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
