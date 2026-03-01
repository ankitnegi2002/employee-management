<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // Departments are now stored directly on employees.department_name.
    }

    public function down(): void
    {
        //
    }
};
