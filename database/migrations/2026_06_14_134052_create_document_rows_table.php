<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(
            'document_rows',
            function (
                Blueprint $table
            ) {

                $table->id();

                $table->foreignId(
                    'upload_id'
                )
                    ->constrained('uploads')
                    ->cascadeOnDelete();

                $table->string(
                    'document_number',
                    50
                );

                $table->string(
                    'title',
                    255
                );

                $table->string(
                    'author',
                    150
                );

                $table->date(
                    'date'
                );

                $table->decimal(
                    'amount',
                    15,
                    2
                );

                $table->text(
                    'description'
                )->nullable();

                $table->boolean(
                    'is_valid'
                )->default(true);

                $table->json(
                    'errors'
                )->nullable();

                $table->timestamps();

                $table->index(
                    'upload_id'
                );

                $table->index(
                    'is_valid'
                );
            }
        );
    }

    public function down(): void
    {
        Schema::dropIfExists(
            'document_rows'
        );
    }
};