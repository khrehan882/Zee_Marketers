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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            // Images
            $table->string('order_image')->nullable();
            $table->string('review_image')->nullable();
            $table->string('refund_image')->nullable();

            // Order Information
            $table->string('order_number')->unique(); // sirf ye unique hai
            $table->string('buyer_paypal');
            $table->string('pm_id'); // ✅ NOT UNIQUE
            $table->dateTime('order_date');

            // Status
            $table->string('status')->default('ordered');
            $table->string('market')->nullable();
            $table->string('commission_status')->nullable();
            $table->timestamp('commission_paid_at')->nullable();
            $table->text('remarks')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
