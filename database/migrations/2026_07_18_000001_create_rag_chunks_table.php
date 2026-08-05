<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rag_chunks', function (Blueprint $table) {
            $table->id();
            $table->string('chunk_type', 50);          // product | client | order | summary
            $table->unsignedBigInteger('source_id')->nullable(); // FK to source record
            $table->text('content');                   // human-readable text chunk
            $table->longText('embedding')->nullable(); // JSON float array (768 dims)
            $table->timestamps();

            $table->index('chunk_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rag_chunks');
    }
};
