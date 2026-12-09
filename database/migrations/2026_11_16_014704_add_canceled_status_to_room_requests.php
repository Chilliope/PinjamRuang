<?php

use Illuminate\Database\Migrations\Migration;
// use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // SQLite stores this as a string in the base migration; only MySQL needs ENUM alteration.
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        DB::statement("
        ALTER TABLE room_requests
        MODIFY status ENUM(
            'pending',
            'rejected',
            'approved',
            'canceled'
        ) NOT NULL DEFAULT 'pending'
    ");
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        DB::statement("
        ALTER TABLE room_requests
        MODIFY status ENUM(
            'pending',
            'rejected',
            'approved'
        ) NOT NULL DEFAULT 'pending'
    ");
    }
};
