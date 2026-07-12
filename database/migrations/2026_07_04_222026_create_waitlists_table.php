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
        Schema::create('waitlists', function (Blueprint $table) {
          $table->id();

            $table->foreignId('service_id')->constrained()->cascadeOnDelete();

            $table->foreignId('staff_id')->nullable()->constrained('staffs')->nullOnDelete();

            $table->string('customer_name');

            $table->string('customer_email');

            $table->string('customer_phone');

            $table->date('preferred_date');

            $table->enum('status',[
                'waiting',
                'offered',
                'booked',
                'expired'
            ])->default('waiting');

            $table->timestamp('offer_expires_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('waitlists');
    }
};
