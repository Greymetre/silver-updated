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
        Schema::create('dealer_account_statements', function (Blueprint $table) {
            $table->id();
            $table->string('info')->nullable();
            $table->string('a_c')->nullable();
            $table->string('serial')->nullable();
            $table->string('date')->nullable();
            $table->string('code')->nullable();
            $table->string('name')->nullable();
            $table->string('billno')->nullable();
            $table->string('bill_date')->nullable();
            $table->string('cheque')->nullable();
            $table->string('debit')->nullable();
            $table->string('credit')->nullable();
            $table->string('balance')->nullable();
            $table->string('d_c')->nullable();
            $table->string('narration')->nullable();
            $table->string('adjusted_bill_no')->nullable();
            $table->string('adjusted_bill_date')->nullable();
            $table->string('adj_amount')->nullable();
            $table->string('num')->nullable();
            $table->string('created_date')->nullable();
            $table->string('sno')->nullable();
            $table->string('user_id')->nullable();
            $table->string('branch_id')->nullable();
            $table->string('bp_code')->nullable();
            $table->string('opening_amount')->nullable();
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
        Schema::dropIfExists('dealer_account_statements');
    }
};
