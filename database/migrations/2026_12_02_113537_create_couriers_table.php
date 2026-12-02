<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('couriers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone', 20)->unique();
            $table->string('email')->nullable()->unique();
            $table->string('identity_number', 20)->unique();
            $table->text('address');
            $table->string('vehicle_type', 20);
            $table->string('vehicle_plate', 15)->nullable()->unique();
            $table->unsignedTinyInteger('level')->default(1);
            $table->string('status', 20)->default('active');
            $table->timestamps();

            $table->index('name');
            $table->index('level');
            $table->index('status');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('couriers');
    }
};
