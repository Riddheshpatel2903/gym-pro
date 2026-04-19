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
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone');
            $table->string('email')->nullable();
            $table->string('member_code')->unique();
            $table->foreignId('plan_id')->constrained('plans');
            $table->date('join_date');
            $table->date('expiry_date')->nullable();
            $table->enum('status', ['active', 'expired', 'blocked'])->default('expired');
            $table->decimal('balance', 10, 2)->default(0);
            $table->integer('grace_days')->default(2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
