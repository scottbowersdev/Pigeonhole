<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('months', function (Blueprint $table) {
            $table->index(['user_id', 'year', 'month'], 'months_user_year_month_index');
        });

        Schema::table('outgoings', function (Blueprint $table) {
            $table->index(['month_id', 'day'], 'outgoings_month_day_index');
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->index('user_id', 'categories_user_id_index');
        });

        Schema::table('wishlists', function (Blueprint $table) {
            $table->index(['user_id', 'purchased'], 'wishlists_user_purchased_index');
        });

        Schema::table('outgoings_recurring', function (Blueprint $table) {
            $table->index('user_id', 'recurring_outgoings_user_id_index');
        });
    }

    public function down(): void
    {
        Schema::table('months', fn (Blueprint $table) => $table->dropIndex('months_user_year_month_index'));
        Schema::table('outgoings', fn (Blueprint $table) => $table->dropIndex('outgoings_month_day_index'));
        Schema::table('categories', fn (Blueprint $table) => $table->dropIndex('categories_user_id_index'));
        Schema::table('wishlists', fn (Blueprint $table) => $table->dropIndex('wishlists_user_purchased_index'));
        Schema::table('outgoings_recurring', fn (Blueprint $table) => $table->dropIndex('recurring_outgoings_user_id_index'));
    }
};
