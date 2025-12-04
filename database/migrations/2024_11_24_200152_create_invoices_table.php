<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number')->unique();
            $table->date('invoice_date');
            $table->date('due_date');
            $table->enum('status', ['unpaid', 'paid', 'partial'])->default('unpaid');
            $table->decimal('collected_amount', 8, 2)->nullable();
            $table->decimal('commission_amount', 8, 2);
            $table->decimal('discount', 8, 2)->default(0);;
            $table->decimal('rate_vat', 8, 2);
            $table->decimal('value_vat', 8, 2);
            $table->decimal('total_amount', 8, 2);
            $table->text('description')->nullable();
            $table->foreignId('section_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('invoices');
    }
};
