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
        Schema::table('items', function (Blueprint $table) {
            $table->integer('ending')->default(0)->after('repair');
        });

        Schema::table('lendings', function (Blueprint $table) {
            $table->date('return_date')->after('returned')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->dropColumn('ending');
        });

        Schema::table('lendings', function (Blueprint $table) {
            $table->dropColumn('return_date');
        });
    }
};
