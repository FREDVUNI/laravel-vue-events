<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCommissionFieldsToPaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('payments', function (Blueprint $table) {
            // Snapshotted at payment time, so changing the rate later never
            // rewrites the commission on past payments.
            $table->decimal('commission_rate', 5, 2)->default(0)->after('amount');
            $table->integer('commission_amount')->default(0)->after('commission_rate');
            $table->integer('organizer_amount')->default(0)->after('commission_amount');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn(['commission_rate', 'commission_amount', 'organizer_amount']);
        });
    }
}
