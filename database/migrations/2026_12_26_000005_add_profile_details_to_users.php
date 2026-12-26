<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Adds profile photo and personal details. Existing data is not changed. */
return new class extends Migration
{
    private const COLUMNS = ['avatar', 'mobile', 'address', 'birth_date', 'gender', 'details_visibility'];

    public function up(): void
    {
        if (! Schema::hasTable('users')) {
            return;
        }
        $add = fn (string $column, Closure $define) => Schema::hasColumn('users', $column)
            || Schema::table('users', fn (Blueprint $table) => $define($table));

        $add('avatar', fn ($t) => $t->string('avatar')->nullable());
        $add('mobile', fn ($t) => $t->string('mobile', 20)->nullable());
        $add('address', fn ($t) => $t->string('address')->nullable());
        $add('birth_date', fn ($t) => $t->date('birth_date')->nullable());
        $add('gender', fn ($t) => $t->string('gender', 10)->nullable());
        // Who sees mobile, address, birth date and gender. Private until the person says otherwise.
        $add('details_visibility', fn ($t) => $t->string('details_visibility', 10)->default('private'));
    }

    public function down(): void
    {
        foreach (self::COLUMNS as $column) {
            if (Schema::hasColumn('users', $column)) {
                Schema::table('users', fn (Blueprint $table) => $table->dropColumn($column));
            }
        }
    }
};
