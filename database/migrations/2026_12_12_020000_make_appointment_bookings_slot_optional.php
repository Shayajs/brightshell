<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('appointment_bookings', function (Blueprint $table): void {
            $table->json('half_days')->nullable()->after('appointment_slot_id');
        });

        Schema::table('appointment_bookings', function (Blueprint $table): void {
            $table->unsignedBigInteger('appointment_slot_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('appointment_bookings', function (Blueprint $table): void {
            $table->dropColumn('half_days');
        });
    }
};
