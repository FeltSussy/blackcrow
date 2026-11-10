<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('email')->nullable()->change();
            $table->string('login')->unique()->nullable();
        });

        /**
         * Resolve existing users not having "login" specified.
         */
        DB::table('users')->update(['login' => DB::raw("'user_' || id::text")]);

        Schema::table('users', function (Blueprint $table) {
            $table->string('login')->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        /**
         * Rollback only if there are no users having NULL email values.
         */
        $emailNull = DB::table('users')
                ->whereNull('email')
                ->exists();

        if ($emailNull) {
            throw new \Exception('Cannot rollback migration: some users have NULL email values.');
        }

        Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('login');
                $table->string('email')->nullable(false)->change();
            });
    }
};
