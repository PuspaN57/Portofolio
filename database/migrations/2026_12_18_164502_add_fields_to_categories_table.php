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
        Schema::table('categories', function (Blueprint $table) {
            if (! Schema::hasColumn('categories', 'type')) {
                $table->string('type')->default('portfolio');
            }
            if (! Schema::hasColumn('categories', 'description')) {
                $table->text('description')->nullable();
            }
            if (! Schema::hasColumn('categories', 'color_hex')) {
                $table->string('color_hex', 20)->nullable();
            }
            if (! Schema::hasColumn('categories', 'display_order')) {
                $table->unsignedInteger('display_order')->default(0);
            }
            if (! Schema::hasColumn('categories', 'is_active')) {
                $table->boolean('is_active')->default(true);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $columns = array_filter(
            ['type', 'description', 'color_hex', 'display_order', 'is_active'],
            fn ($column) => Schema::hasColumn('categories', $column)
        );

        if ($columns) {
            Schema::table('categories', function (Blueprint $table) use ($columns) {
                $table->dropColumn($columns);
            });
        }
    }
};