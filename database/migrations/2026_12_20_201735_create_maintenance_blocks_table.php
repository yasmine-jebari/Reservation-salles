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
       Schema::create('maintenance_blocks', function (Blueprint $table) {
    $table->id();
    $table->foreignId('room_id')->constrained('rooms');
    $table->foreignId('created_by')->constrained('users');
    $table->dateTime('starts_at');
    $table->dateTime('ends_at');
    $table->string('reason', 255)->nullable();
    $table->timestamp('created_at')->useCurrent();
    $table->index(['room_id', 'starts_at', 'ends_at'], 'idx_block_dates');
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maintenance_blocks');
    }
};
