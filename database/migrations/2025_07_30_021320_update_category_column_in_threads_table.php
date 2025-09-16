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
        Schema::table('threads', function (Blueprint $table) {
            // remove the old string column
            $table->dropColumn('category');

            // add new foreign key column
            $table->foreignId('category_id')
                  ->nullable()
                  ->constrained('categories')
                  ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('threads', function (Blueprint $table) {
            // drop the new foreign key column
            $table->dropForeign(['category_id']);
            $table->dropColumn('category_id');

            // add back the old string column if you roll back
            $table->string('category')->nullable();
        });
    }
};
