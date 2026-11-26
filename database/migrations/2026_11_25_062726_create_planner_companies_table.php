<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
companies that own projects
a company might have multiple projects
*/
return new class extends Migration
{
    private string $pgsql_schema = "planner.";

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create($this->pgsql_schema.'companies', function (Blueprint $table) {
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
        Schema::dropIfExists($this->pgsql_schema.'companies');
    }
};
