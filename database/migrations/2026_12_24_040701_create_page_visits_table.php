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
        Schema::create('page_visits', function (Blueprint $table) {
            $table->bigIncrements('id_page_visits');
            $table->string('route_name', 100);
            $table->string('path', 255);
            $table->char('visitor_hash', 64);
            $table->date('visited_date');
            $table->unique(['route_name', 'visitor_hash', 'visited_date'], 'page_visits_daily_unique');
            $table->index('visited_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('page_visits');
    }
};
