<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('employees')) {
            Schema::table('employees', function (Blueprint $table) {
                if (! Schema::hasColumn('employees', 'department_name')) {
                    $table->string('department_name')->nullable()->after('address');
                }

                if (! Schema::hasColumn('employees', 'manager_name')) {
                    $table->string('manager_name')->nullable()->after('department_name');
                }
            });

            if (Schema::hasTable('departments')
                && Schema::hasColumn('employees', 'department_id')
                && Schema::hasColumn('employees', 'department_name')) {
                DB::statement(
                    'UPDATE employees
                     SET department_name = (
                         SELECT departments.name
                         FROM departments
                         WHERE departments.id = employees.department_id
                     )
                     WHERE department_name IS NULL'
                );
            }

            Schema::table('employees', function (Blueprint $table) {
                if (Schema::hasColumn('employees', 'department_id')) {
                    $table->dropConstrainedForeignId('department_id');
                }

                if (Schema::hasColumn('employees', 'manager_id')) {
                    $table->dropConstrainedForeignId('manager_id');
                }
            });
        }

        Schema::dropIfExists('departments');
    }

    public function down(): void
    {
        if (! Schema::hasTable('departments')) {
            Schema::create('departments', function (Blueprint $table) {
                $table->id();
                $table->string('name')->unique();
                $table->timestamps();
            });
        }

        if (Schema::hasTable('employees')) {
            Schema::table('employees', function (Blueprint $table) {
                if (! Schema::hasColumn('employees', 'department_id')) {
                    $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
                }

                if (! Schema::hasColumn('employees', 'manager_id')) {
                    $table->foreignId('manager_id')->nullable()->constrained('employees')->nullOnDelete();
                }

                if (Schema::hasColumn('employees', 'manager_name')) {
                    $table->dropColumn('manager_name');
                }

                if (Schema::hasColumn('employees', 'department_name')) {
                    $table->dropColumn('department_name');
                }
            });
        }
    }
};
