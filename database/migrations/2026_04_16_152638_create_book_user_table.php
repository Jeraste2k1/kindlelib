<?php

use App\Enums\LoanStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('book_user', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('user_id')
                ->constrained()
                ->cascadeOnDelete();
            $table->foreignUuid('book_id')
                ->constrained()
                ->cascadeOnDelete();
            $table->timestamp('loaned_at')->useCurrent();         // date du prêt
            $table->timestamp('due_at')->nullable();               // date de retour prévue
            $table->timestamp('returned_at')->nullable();          // date de retour réelle
            $table->enum('status', LoanStatus::values())
                ->default(LoanStatus::EnCours->value);
            $table->timestamps();

            // Un même utilisateur ne peut pas louer le même livre 2 fois en cours
            $table->unique(['user_id', 'book_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('book_user');
    }
};
