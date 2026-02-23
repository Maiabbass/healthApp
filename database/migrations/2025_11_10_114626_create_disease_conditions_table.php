<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('disease_conditions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_record_id')->constrained('patient_records')->onDelete('cascade');
            $table->foreignId('doctor_id')->constrained('users')->onDelete('cascade');
            $table->string('disease_name');
            $table->text('description');
            $table->text('medications')->nullable();
            $table->json('attachments')->nullable();
            $table->date('date');
            $table->timestamps();
            
            
            $table->index('patient_record_id');
            $table->index('doctor_id');
            $table->index('date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('disease_conditions');
    }
};