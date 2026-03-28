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
        Schema::create('tr_assign_requests', function (Blueprint $table) {
            $table->id('tr_assign_request_id');
            $table->integer('tr_request_id');
            $table->boolean('report_type')->default(true);
            $table->integer('tasks_executor');
            $table->text('final_report')->nullable();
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
        Schema::dropIfExists('tr_assign_requests');
    }
};
