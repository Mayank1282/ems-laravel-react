<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * decimal(10,2) caps every money value at 99,999,999.99, which overflows for
 * high-denomination currencies (IDR, VND, COP). Widen to decimal(15,2).
 * Day/hour columns are left alone — only currency amounts change.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->decimal('salary', 15, 2)->nullable()->change();
        });

        Schema::table('increments', function (Blueprint $table) {
            $table->decimal('previous_salary', 15, 2)->change();
            $table->decimal('amount', 15, 2)->change();
            $table->decimal('new_salary', 15, 2)->change();
            $table->decimal('arrears_amount', 15, 2)->default(0)->change();
        });

        Schema::table('payrolls', function (Blueprint $table) {
            $table->decimal('base_salary', 15, 2)->change();
            $table->decimal('arrears', 15, 2)->default(0)->change();
            $table->decimal('overtime', 15, 2)->default(0)->change();
            $table->decimal('leave_deduction', 15, 2)->default(0)->change();
            $table->decimal('net_salary', 15, 2)->change();
        });

        Schema::table('overtimes', function (Blueprint $table) {
            $table->decimal('amount', 15, 2)->default(0)->change();
        });
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->decimal('salary', 10, 2)->nullable()->change();
        });

        Schema::table('increments', function (Blueprint $table) {
            $table->decimal('previous_salary', 10, 2)->change();
            $table->decimal('amount', 10, 2)->change();
            $table->decimal('new_salary', 10, 2)->change();
            $table->decimal('arrears_amount', 10, 2)->default(0)->change();
        });

        Schema::table('payrolls', function (Blueprint $table) {
            $table->decimal('base_salary', 10, 2)->change();
            $table->decimal('arrears', 10, 2)->default(0)->change();
            $table->decimal('overtime', 10, 2)->default(0)->change();
            $table->decimal('leave_deduction', 10, 2)->default(0)->change();
            $table->decimal('net_salary', 10, 2)->change();
        });

        Schema::table('overtimes', function (Blueprint $table) {
            $table->decimal('amount', 10, 2)->default(0)->change();
        });
    }
};
