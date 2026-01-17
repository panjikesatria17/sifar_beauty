<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('member_registrations', function (Blueprint $table) {
            $table->string('reg_number')->nullable()->unique()->after('password');
            $table->string('photo_path')->nullable()->after('reg_number');
            $table->timestamp('card_ready_at')->nullable()->after('approved_at');
        });
    }

    public function down(): void
    {
        Schema::table('member_registrations', function (Blueprint $table) {
            $table->dropColumn(['reg_number', 'photo_path', 'card_ready_at']);
        });
    }
};
