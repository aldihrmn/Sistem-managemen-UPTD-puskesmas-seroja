<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('schedule_request_items', function (Blueprint $table) {
            $table->time('requested_start')->nullable()->change();
            $table->time('requested_end')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('schedule_request_items', function (Blueprint $table) {
            $table->time('requested_start')->nullable(false)->change();
            $table->time('requested_end')->nullable(false)->change();
        });
    }
};
