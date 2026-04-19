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
    Schema::create('bills', function (Blueprint $table) {
        $table->id();
        $table->string('bill_code')->unique(); // BILL-0001
        $table->foreignId('patient_id')->constrained()->onDelete('cascade');
        $table->foreignId('appointment_id')->constrained()->onDelete('cascade');
        $table->decimal('consultation_fee', 10, 2)->default(0);
        $table->decimal('medicine_charges', 10, 2)->default(0);
        $table->decimal('lab_charges', 10, 2)->default(0);
        $table->decimal('other_charges', 10, 2)->default(0);
        $table->decimal('discount', 10, 2)->default(0);
        $table->decimal('total_amount', 10, 2);
        $table->enum('status', ['pending', 'paid', 'partial'])->default('pending');
        $table->enum('payment_method', ['cash', 'card', 'online'])->nullable();
        $table->timestamp('paid_at')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bills');
    }
};
