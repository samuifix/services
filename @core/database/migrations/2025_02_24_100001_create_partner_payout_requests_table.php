<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Partner withdrawal requests. Standard: request → approve/reject → record.
     */
    public function up(): void
    {
        Schema::create('partner_payout_requests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->comment('Partner');
            $table->decimal('amount', 12, 2);
            $table->string('currency', 3)->default('THB');
            $table->string('status', 20)->default('pending')->comment('pending, approved, rejected');
            $table->text('partner_note')->nullable();
            $table->text('admin_note')->nullable();
            $table->string('payment_receipt')->nullable()->comment('Proof of transfer reference');
            $table->string('payment_method', 64)->nullable()->comment('e.g. bank_transfer');
            $table->timestamp('requested_at')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->unsignedBigInteger('processed_by')->nullable()->comment('Admin user id');
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->index(['user_id', 'status']);
            $table->index('requested_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('partner_payout_requests');
    }
};
