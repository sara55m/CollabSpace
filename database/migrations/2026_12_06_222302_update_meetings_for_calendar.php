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
        Schema::table('meetings', function (Blueprint $table) {
            $table->dateTime('starts_at')->change();
            $table->dateTime('ends_at')->after('starts_at');
        });

        Schema::table('meeting_user', function (Blueprint $table) {
            // pending | accepted | declined
            $table->string('response')->default('pending')->after('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('meetings', function (Blueprint $table) {
            $table->timestamp('starts_at')->change();
            $table->dropColumn('ends_at');
        });

        Schema::table('meeting_user', function (Blueprint $table) {
            $table->dropColumn('response');
        });
    }
};
