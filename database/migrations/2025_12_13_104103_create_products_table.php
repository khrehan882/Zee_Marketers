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
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            // Image
            $table->string('image')->nullable();

            // Basic Info
            $table->string('keyword');
            $table->string('brand_name')->nullable();
            $table->string('amz_sold_by');
            $table->string('product_link')->nullable();
            $table->string('seller')->nullable();
            $table->decimal('product_price', 10, 2)->nullable();

            // Product Details
            $table->decimal('commission', 10, 2);
            $table->string('market');
            $table->integer('sales_limit_per_day')->default(2);
            $table->integer('sales_limit_overall')->default(10);

            // Conditions
            $table->text('refund_conditions')->nullable();
            $table->text('commission_conditions')->nullable();
            $table->text('instructions')->nullable();
            $table->text('picture_video_instructions')->nullable();

            $table->timestamps();
        });

        Schema::table('products', function (Blueprint $table) {
            $table->string('status')->default('active');
             $table->softDeletes(); // SoftDelete
        });
    }



    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
