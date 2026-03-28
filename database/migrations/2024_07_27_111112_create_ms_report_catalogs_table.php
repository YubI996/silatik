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
        Schema::create('ms_report_catalogs', function (Blueprint $table) {
            $table->id('report_catalog_id');
            $table->string('report_name');
            $table->string('report_desc');
            $table->boolean('status')->default(true);
            $table->timestamps();
            $table->softDeletes();
            $table->foreignIdFor(config('auth.providers.users.model'), 'created_by')->nullable();
            $table->foreignIdFor(config('auth.providers.users.model'), 'updated_by')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ms_report_catalogs');
    }
};
