<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('uploads', function (
            Blueprint $table
        ) {

            $table->id();

            $table->string('file_name');

            $table->string('status', 20);

            $table->unsignedInteger(
                'accepted_rows'
            )->default(0);

            $table->unsignedInteger(
                'rejected_rows'
            )->default(0);

            $table->timestamp(
                'processed_at'
            )->nullable();

            $table->timestamps();

            $table->index('status');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(
            'uploads'
        );
    }
};