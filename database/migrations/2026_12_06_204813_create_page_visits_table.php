<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePageVisitsTable extends Migration
{
    public function up()
    {
        Schema::create('page_visits', function (Blueprint $table) {
            $table->id();
            $table->string('url')->index();
            $table->string('ip', 45)->index();
            $table->text('user_agent')->nullable();
            $table->string('period')->index(); // daily, monthly, yearly
            $table->date('period_date')->index();
            $table->unsignedInteger('count')->default(1);
            $table->timestamps();
            
            $table->unique(['url', 'ip', 'period', 'period_date'], 'page_visits_unique');
        });
    }

    public function down()
    {
        Schema::dropIfExists('page_visits');
    }
}