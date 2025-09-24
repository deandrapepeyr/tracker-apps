<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->string('service_code')->nullable()->after('courier');
            $table->date('shipped_at')->nullable()->after('service_code');
        });

        Schema::table('tracking_events', function (Blueprint $table) {
            $table->string('proof_path')->nullable()->after('note');
        });
    }

    public function down(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->dropColumn(['service_code', 'shipped_at']);
        });

        Schema::table('tracking_events', function (Blueprint $table) {
            $table->dropColumn('proof_path');
        });
    }
};























