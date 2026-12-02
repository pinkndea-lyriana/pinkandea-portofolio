<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            if (!Schema::hasColumn('projects', 'category')) {
                $table->string('category')->default('Project Web')->after('title');
            }
            if (!Schema::hasColumn('projects', 'description')) {
                $table->text('description')->nullable()->after('category');
            }
            if (!Schema::hasColumn('projects', 'tech_stack')) {
                $table->string('tech_stack')->nullable()->after('description');
            }
            if (!Schema::hasColumn('projects', 'github_link')) {
                $table->string('github_link')->nullable()->after('tech_stack');
            }
            if (!Schema::hasColumn('projects', 'report_file')) {
                $table->string('report_file')->nullable()->after('image');
            }
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $columns = ['category', 'description', 'tech_stack', 'github_link', 'report_file'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('projects', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};