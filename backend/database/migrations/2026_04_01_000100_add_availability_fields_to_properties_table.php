<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->string('availability_status', 30)->default('available')->after('status');
            $table->timestamp('available_from')->nullable()->after('availability_status');
            $table->timestamp('available_until')->nullable()->after('available_from');
            $table->timestamp('availability_confirmed_at')->nullable()->after('available_until');
        });
    }

    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->dropColumn([
                'availability_status',
                'available_from',
                'available_until',
                'availability_confirmed_at',
            ]);
        });
    }
};
