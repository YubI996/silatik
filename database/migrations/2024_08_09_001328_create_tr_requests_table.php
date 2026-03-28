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
        Schema::create('tr_requests', function (Blueprint $table) {
            $table->id('tr_request_id');
            $table->integer('report_catalog_id');
            $table->string('name');
            $table->string('subject');
            $table->text('description');
            $table->integer('no_telephone');
            // $table->string('latitude')->nullable();
            // $table->string('longitude')->nullable();
            $table->text('attachment')->nullable();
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
        Schema::dropIfExists('tr_requests');
    }
};
