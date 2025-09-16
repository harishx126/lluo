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
Schema::table('posts', function (Blueprint $table) {
$table->unsignedBigInteger('parent_post_id')->nullable()->after('reply_id');
// Optional: Add foreign key if you want referential integrity
// $table->foreign('parent_post_id')->references('id')->on('posts')->onDelete('cascade');
});
}

    /**
     * Reverse the migrations.
     */
public function down(): void
{
Schema::table('posts', function (Blueprint $table) {
// First drop foreign key if you added it
// $table->dropForeign(['parent_post_id']);            
$table->dropColumn('parent_post_id');
});
}
};
