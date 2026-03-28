<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('ms_opds', function (Blueprint $table) {
            $table->id('ms_opd_id');
            $table->string('nomor_opd');
            $table->string('desc_opd');
            $table->timestamps();
            $table->softDeletes();
            // $table->createdUpdatedBy();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ms_opds');
    }
};
