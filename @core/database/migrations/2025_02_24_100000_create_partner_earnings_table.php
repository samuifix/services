<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Partner (affiliate) commission records. Standard: one row per earning event.
     */
    public function up(): void
    {
        Schema::create('partner_earnings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->comment('Partner (affiliate)');
            $table->decimal('amount', 12, 2);
            $table->string('currency', 3)->default('THB');
            $table->string('source_type', 32)->nullable()->comment('e.g. order, bonus');
            $table->unsignedBigInteger('source_id')->nullable()->comment('e.g. order_id');
            $table->string('status', 20)->default('completed')->comment('pending, completed, reversed');
            $table->text('note')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->index(['user_id', 'status']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('partner_earnings');
    }
};
