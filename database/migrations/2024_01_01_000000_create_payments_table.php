<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePaymentsTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('payments')) {
            Schema::create('payments', function (Blueprint $table) {
                $table->id();
                $table->string('order_id');
                $table->string('payment_id')->nullable();
                $table->string('gateway');
                $table->decimal('amount', 10, 2);
                $table->string('currency', 3)->default('INR');
                $table->string('status'); // pending, completed, failed, refunded
                $table->text('description')->nullable();
                $table->json('metadata')->nullable();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->foreignId('course_id')->nullable()->constrained()->onDelete('set null');
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('payments');
    }
}
