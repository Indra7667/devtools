<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    private array $relations = [
        [
            # [1:m] each company might have several projects
            "name" => "fk_1m_company_projects",
            "parent" => "planner.companies",
            "child" => "planner.projects",
            "foreign_key" => "company_id"
        ],
        [
            # [1:m] each company might have several apps
            "name" => "fk_1m_company_apps",
            "parent" => "planner.companies",
            "child" => "planner.apps",
            "foreign_key" => "company_id",
        ],
        [
            # [m:m] - each app might be used for several projects
            "name" => "fk_mm_projectapp_app",
            "parent" => "planner.apps",
            "child" => "planner.project_app",
            "foreign_key" => "app_id",
        ],
        [
            # [m:m] each project might need several apps
            "name" => "fk_mm_projectapp_project",
            "parent" => "planner.projects",
            "child" => "planner.project_app",
            "foreign_key" => "project_id",
        ],
        [
            # [1:m] each app might have several features
            "name" => "fk_1m_app_features",
            "parent" => "planner.apps",
            "child" => "planner.features",
            "foreign_key" => "app_id",
        ],
        [
            # [1:m] each features might have several functions
            "name" => "fk_1m_feature_functions",
            "parent" => "planner.features",
            "child" => "planner.functions",
            "foreign_key" => "feature_id",
        ],
        [
            # [4way pivot]
            # each (actor) might ran multiple functions
            # each function might [CRUD] multiple data
            "name" => "fk_mm_actorfunctions_actor",
            "parent" => "planner.actors",
            "child" => "planner.actor_function",
            "foreign_key" => "actor_id",
        ],
        [
            # [4way pivot]
            # each actor might ran multiple (functions)
            # each function might [CRUD] multiple data
            "name" => "fk_mm_actorfunctions_functions",
            "parent" => "planner.functions",
            "child" => "planner.actor_function",
            "foreign_key" => "function_id",
        ],
        [
            # [4way pivot]
            # each actor might ran multiple functions
            # each function might ([CRUD]) multiple data
            "name" => "fk_mm_actorfunctions_actions",
            "parent" => "planner.actions",
            "child" => "planner.actor_function",
            "foreign_key" => "action_id",
        ],
        [
            # [4way pivot]
            # each actor might ran multiple functions
            # each function might [CRUD] multiple (data)
            "name" => "fk_mm_actorfunctions_data",
            "parent" => "planner.data",
            "child" => "planner.actor_function",
            "foreign_key" => "data_id",
        ],
        [
            # [m:1] each datum has a type
            "name" => "fk_1m_datatype_datas",
            "parent" => "planner.data_types",
            "child" => "planner.data",
            "foreign_key" => "data_type_id",
        ],
        [
            # [m:m] each feature might have multiple tags
            "name" => "fk_mm_featuretag_feature",
            "parent" => "planner.features",
            "child" => "planner.feature_tag",
            "foreign_key" => "feature_id",
        ],
        [
            # [m:m] each tag might be used by multiple features
            "name" => "fk_mm_featuretag_tag",
            "parent" => "master.tags",
            "child" => "planner.feature_tag",
            "foreign_key" => "tag_id",
        ],
        [
            # template, don't edit, don't delete
            "name" => "",
            "parent" => "",
            "child" => "",
            "foreign_key" => "",
        ],
    ];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        foreach ($this->relations as $relations) {
            $this->generate(
                $relations['parent'],
                $relations['child'],
                $relations['foreign_key'],
                $relations['name'],
                $relations['onDelete'] ?? null,
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        foreach ($this->relations as $relations) {
            $this->remove(
                $relations['parent'],
                $relations['child'],
                $relations['foreign_key'],
                $relations['name'],
            );
        }
    }

    private function generate(
        string $parent,
        string $child,
        string $foreign_key,
        string $name,
        ?string $onDelete = "cascade"
    ): void {
        if (
            !empty($parent) &&
            !empty($child) &&
            !empty($foreign_key) &&
            !empty($name)
        ) {
            if (Schema::hasTable($child) && Schema::hasTable($parent)) {
                Schema::table($child, function (Blueprint $table) use (
                    $foreign_key,
                    $onDelete,
                    $parent,
                    $name,
                ) {
                    $table
                        ->foreignId($foreign_key)
                        ->constrained($parent, indexName: $name ?? null)
                        ->cascadeOnUpdate()
                        ->onDelete($onDelete);
                });
            }
        }
    }
    private function remove(
        string $parent,
        string $child,
        string $foreign_key,
        string $name,
    ): void {
        if (
            !empty($parent) &&
            !empty($child) &&
            !empty($foreign_key) &&
            !empty($name)
        ) {
            if (Schema::hasTable($child) && Schema::hasTable($parent)) {
                Schema::table($child, function (Blueprint $table) use (
                    $foreign_key,
                    $name,
                ) {
                    $table->dropForeign($name);
                    $table->removeColumn($foreign_key);
                });
            }
        }
    }
};
