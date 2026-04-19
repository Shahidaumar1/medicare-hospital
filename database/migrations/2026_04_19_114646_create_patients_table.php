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
    Schema::create('patients', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->string('patient_code')->unique(); // P-0001
        $table->date('date_of_birth');
        $table->enum('gender', ['male', 'female', 'other']);
        $table->enum('blood_group', ['A+','A-','B+','B-','AB+','AB-','O+','O-']);
        $table->text('address');
        $table->string('city');
        $table->string('emergency_contact')->nullable();
        $table->string('emergency_contact_name')->nullable();
        $table->text('allergies')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};
