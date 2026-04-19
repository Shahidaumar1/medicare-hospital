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
    Schema::create('lab_orders', function (Blueprint $table) {
        $table->id();
        $table->string('order_code')->unique(); // LAB-0001
        $table->foreignId('patient_id')->constrained()->onDelete('cascade');
        $table->foreignId('lab_test_id')->constrained()->onDelete('cascade');
        $table->foreignId('doctor_id')->constrained()->onDelete('cascade');
        $table->enum('status', ['pending','processing','completed'])->default('pending');
        $table->text('result')->nullable();
        $table->string('report_file')->nullable(); // PDF upload
        $table->timestamp('result_date')->nullable();
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lab_oders');
    }
};
