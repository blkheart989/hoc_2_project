<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('user_investments', function (Blueprint $table) {
            $table->id();
            $table->string('user_name');
            $table->string('user_email');
            $table->string('package_name');
            $table->decimal('invested_amount', 15, 2);
            $table->decimal('daily_earning', 15, 2);
            $table->integer('term_days');
            $table->integer('days_completed')->default(0);
            $table->decimal('total_earned', 15, 2)->default(0);
            $table->string('status')->default('active');
            $table->date('start_date');
            $table->date('end_date');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('user_investments');
    }
};