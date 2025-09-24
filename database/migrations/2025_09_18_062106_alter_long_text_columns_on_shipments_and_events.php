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
        Schema::table('shipments', function (Blueprint $table) {
            // Allow very long text for addresses and status/location
            $table->longText('origin_address')->change();
            $table->longText('destination_address')->change();
            $table->longText('last_status')->change();
            $table->longText('last_location')->change();
        });

        Schema::table('tracking_events', function (Blueprint $table) {
            $table->longText('status')->change();
            $table->longText('location')->change();
            $table->longText('note')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->text('origin_address')->change();
            $table->text('destination_address')->change();
            $table->string('last_status')->change();
            $table->string('last_location')->change();
        });

        Schema::table('tracking_events', function (Blueprint $table) {
            $table->string('status')->change();
            $table->string('location')->change();
            $table->text('note')->nullable()->change();
        });
    }
};
