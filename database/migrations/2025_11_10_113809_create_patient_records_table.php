<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('patient_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('doctor_id')->constrained('users')->onDelete('cascade');
            $table->date('date');
            $table->text('disease_condition');
            $table->text('medications')->nullable();
            $table->text('description')->nullable();
            $table->json('attachments')->nullable(); 
            $table->timestamps();
            
      
            $table->index('patient_id');
            $table->index('doctor_id');
            $table->index('date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patient_records');
    }
};