<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTransactionsTable extends Migration
{
    /**
     * Exécutez les migrations.
     *
     * @return void
     */
   // Fichier de migration (ex: `YYYY_MM_DD_HHMMSS_create_transactions_table.php`)
public function up()
{
    Schema::create('transactions', function (Blueprint $table) {
        $table->id();

        // $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->decimal('montant', 10, 2);
        $table->enum('type', ['revenu', 'dépense']);
        $table->date('date');
        $table->foreignId('categorie_id')->constrained()->onDelete('cascade');
        $table->string('description')->nullable();
        $table->timestamps();
    });
}
    /**
     * Annulez les migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('transactions');
    }
}

