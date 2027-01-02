<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('occasions', function (Blueprint $table) {
            $table->string('status', 20)->default('active')->after('sort_order');
            $table->index(['status', 'sort_order']);
        });

        Schema::table('collections', function (Blueprint $table) {
            $table->string('status', 20)->default('active')->after('sort_order');
            $table->index(['status', 'type', 'sort_order']);
        });

        DB::table('occasions')->where('is_active', false)->update(['status' => 'disabled']);
        DB::table('collections')->where('is_active', false)->update(['status' => 'disabled']);

        Schema::table('product_images', function (Blueprint $table) {
            $table->foreignId('occasion_id')->nullable()->after('category_id')->constrained()->restrictOnDelete();
            $table->foreignId('collection_id')->nullable()->after('occasion_id')->constrained()->restrictOnDelete();
            $table->index(['occasion_id', 'sort_order']);
            $table->index(['collection_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::table('product_images', function (Blueprint $table) {
            $table->dropConstrainedForeignId('occasion_id');
            $table->dropConstrainedForeignId('collection_id');
        });

        Schema::table('occasions', function (Blueprint $table) {
            $table->dropIndex(['status', 'sort_order']);
            $table->dropColumn('status');
        });

        Schema::table('collections', function (Blueprint $table) {
            $table->dropIndex(['status', 'type', 'sort_order']);
            $table->dropColumn('status');
        });
    }
};
