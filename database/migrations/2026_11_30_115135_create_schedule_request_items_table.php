<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schedule_request_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('schedule_request_id')
                ->constrained('schedule_requests')
                ->cascadeOnDelete();

            $table->date('requested_date');

            $table->foreignId('department_id')
                ->constrained('departments')
                ->restrictOnDelete();

            $table->foreignId('shift_id')
                ->nullable()
                ->constrained('shifts')
                ->nullOnDelete();

            $table->time('requested_start');
            $table->time('requested_end');

            $table->boolean('crosses_midnight')->default(false);

            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schedule_request_items');
    }
};
