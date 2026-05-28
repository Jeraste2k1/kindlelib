<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::table('book_user', function (Blueprint $table) {
        // 1. On supprime l'ancienne contrainte
        $table->dropUnique(['user_id', 'book_id', 'status']);
    });

    // 2. On ajoute le nouvel index partiel pour PostgreSQL
    DB::statement('CREATE UNIQUE INDEX book_user_active_loan_unique
                   ON book_user (user_id, book_id)
                   WHERE status = \'en cours\'');
}

public function down(): void
{
    DB::statement('DROP INDEX book_user_active_loan_unique');

    Schema::table('book_user', function (Blueprint $table) {
        $table->unique(['user_id', 'book_id', 'status']);
    });
}
};
