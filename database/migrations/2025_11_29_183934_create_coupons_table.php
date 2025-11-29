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
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            
            // Basic Information
            $table->string('name');
            $table->text('description')->nullable();
            $table->foreignId('store_id')->constrained()->onDelete('cascade');
            
            // Coupon Details
            $table->enum('coupon_type', ['sales', 'codes', 'printable']);
            $table->string('coupon_url');
            $table->date('start_date')->nullable();
            $table->date('expires')->nullable();
            $table->string('discount_value');
            
            // SEO Fields
            $table->text('meta_keywords')->nullable();
            $table->text('meta_description')->nullable();
            
            // Status
            $table->boolean('status')->default(true);
            
            // Timestamps
            $table->timestamps();
            
            // Indexes
            $table->index('store_id');
            $table->index('coupon_type');
            $table->index('status');
            $table->index(['status', 'coupon_type']);
        });

        // Many-to-Many relationship table for categories
        Schema::create('category_coupon', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->foreignId('coupon_id')->constrained()->onDelete('cascade');
            $table->timestamps();
            
            $table->unique(['category_id', 'coupon_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('category_coupon');
        Schema::dropIfExists('coupons');
    }
};