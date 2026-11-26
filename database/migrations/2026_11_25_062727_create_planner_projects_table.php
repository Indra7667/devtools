<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
projects of a company
one company may own many project
each project might have multiple apps
*/
return new class extends Migration
{
    private string $pgsql_schema = "planner.";

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create($this->pgsql_schema.'projects', function (Blueprint $table) {
            $table->id()->generatedAs()->always();
            $table->string('name');
            $table->longText('description')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists($this->pgsql_schema.'projects');
    }
};
