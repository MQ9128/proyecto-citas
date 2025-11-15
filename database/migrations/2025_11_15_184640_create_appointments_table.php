<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAppointmentsTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('doctor_id')->constrained('doctors')->cascadeOnDelete();
            // paciente puede ser usuario (opcional)
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();

            $table->string('patient_name');
            $table->string('patient_email');
            $table->string('patient_phone')->nullable();

            // almacenamos fecha y hora inicio/fin explícitos (UTC recomendable)
            $table->dateTime('start_datetime');
            $table->dateTime('end_datetime');

            $table->enum('status', ['pending','confirmed','completed','rejected','cancelled'])->default('pending');

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['doctor_id', 'start_datetime']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');}
}
