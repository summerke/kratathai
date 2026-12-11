<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->ulid('ulid')->unique();
            $table->string('number')->nullable()->unique()->comment('Filled right after insert, based on the id');
            $table->string('status')->index();
            $table->string('payment_status')->index();
            $table->string('fulfilment_type');
            $table->foreignId('time_slot_id')->constrained()->restrictOnDelete();
            $table->date('slot_date')->index();
            $table->string('slot_time', 5);
            $table->unsignedSmallInteger('capacity_weight')->default(1);
            $table->string('customer_name');
            $table->string('customer_email');
            $table->string('customer_phone')->nullable();
            $table->string('street')->nullable();
            $table->string('house_number')->nullable();
            $table->string('postal_code')->nullable();
            $table->string('city')->nullable();
            $table->foreignId('delivery_zone_id')->nullable()->constrained()->nullOnDelete();
            $table->text('notes')->nullable();
            $table->unsignedInteger('subtotal');
            $table->unsignedInteger('delivery_cost')->default(0);
            $table->unsignedInteger('tip')->default(0);
            $table->unsignedInteger('total');
            $table->unsignedInteger('vat_total')->default(0);
            $table->string('mollie_payment_id')->nullable()->index();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->text('internal_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
