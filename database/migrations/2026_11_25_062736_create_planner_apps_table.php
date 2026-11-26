<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
apps that a company make to fulfill their project(s)
one app could be reused for several projects
one app could have multiple features
*/
return new class extends Migration
{
    private string $pgsql_schema = "planner.";

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create($this->pgsql_schema.'apps', function (Blueprint $table) {
            $table->id()->generatedAs()->always();
            $table->string('name');
            $table->longText('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists($this->pgsql_schema.'apps');
    }
};
