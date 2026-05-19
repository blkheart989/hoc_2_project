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
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('package_id');
            $table->string('package_name');
            $table->decimal('invested_amount', 15, 2);
            $table->decimal('daily_earning', 15, 2);
            $table->integer('term_days');
            $table->integer('days_completed')->default(0);
            $table->decimal('total_earned', 15, 2)->default(0);
            $table->enum('status', ['active', 'completed', 'cancelled'])->default('active');
            $table->date('start_date');
            $table->date('end_date');
            $table->timestamps();
            
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('package_id')->references('id')->on('mining_packages')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('user_investments');
    }
};