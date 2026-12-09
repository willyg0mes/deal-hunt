<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('games', function (Blueprint $table) {
            $table->unsignedBigInteger('steam_app_id')->nullable()->after('external_id');
            $table->boolean('is_free_temporarily')->default(false)->after('is_free_permanently');
            $table->timestamp('free_temporary_until')->nullable()->after('free_since');
            $table->timestamp('steam_price_checked_at')->nullable()->after('free_temporary_until');

            $table->index('steam_app_id');
            $table->index('is_free_temporarily');
        });
    }

    public function down(): void
    {
        Schema::table('games', function (Blueprint $table) {
            $table->dropIndex(['steam_app_id']);
            $table->dropIndex(['is_free_temporarily']);
            $table->dropColumn([
                'steam_app_id',
                'is_free_temporarily',
                'free_temporary_until',
                'steam_price_checked_at',
            ]);
        });
    }
};
