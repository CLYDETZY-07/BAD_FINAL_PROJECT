<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        $tables = [
            'participants',
            'coordinators',
            'training_sessions',
            'attendances',
            'reports',
            'accounts',
            'admins',
        ];

        foreach ($tables as $tableName) {
            if (!Schema::hasTable($tableName)) {
                continue;
            }

            // Only add timestamps if they're missing
            if (!Schema::hasColumn($tableName, 'created_at') && !Schema::hasColumn($tableName, 'updated_at')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->timestamps();
                });
            } else {
                // Add individually if one is missing
                Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                    if (!Schema::hasColumn($tableName, 'created_at')) {
                        $table->timestamp('created_at')->nullable();
                    }
                    if (!Schema::hasColumn($tableName, 'updated_at')) {
                        $table->timestamp('updated_at')->nullable();
                    }
                });
            }
        }
    }

    public function down()
    {
        $tables = [
            'participants',
            'coordinators',
            'training_sessions',
            'attendances',
            'reports',
            'accounts',
            'admins',
        ];

        foreach ($tables as $tableName) {
            if (!Schema::hasTable($tableName)) {
                continue;
            }

            $columns = [];
            if (Schema::hasColumn($tableName, 'created_at')) {
                $columns[] = 'created_at';
            }
            if (Schema::hasColumn($tableName, 'updated_at')) {
                $columns[] = 'updated_at';
            }

            if (!empty($columns)) {
                Schema::table($tableName, function (Blueprint $table) use ($columns) {
                    $table->dropColumn($columns);
                });
            }
        }
    }
};
