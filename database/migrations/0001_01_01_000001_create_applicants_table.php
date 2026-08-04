<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applicants', function (Blueprint $table) {
            $table->id();
            $table->string('national_id_number')->unique();
            $table->string('applicant_name');
            $table->string('email')->nullable();
            $table->string('phone_number')->nullable();
            $table->string('registration_center')->nullable();
            $table->date('application_date')->nullable();
            $table->enum('status', [
                'pending',
                'approved',
                'rejected',
                'processing',
                'ready',
                'collected'
            ])->default('pending');
            $table->string('collection_location')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('status');
            $table->index('national_id_number');
            $table->index('applicant_name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applicants');
    }
};
