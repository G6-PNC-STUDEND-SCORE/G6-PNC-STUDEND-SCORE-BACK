<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // The classes table is created by a later migration on a fresh install.
        if (!Schema::hasTable('classes')) {
            return;
        }

        Schema::table('classes', function (Blueprint $table) {
            if (!Schema::hasColumn('classes', 'generation')) $table->string('generation')->nullable();
            if (!Schema::hasColumn('classes', 'room')) $table->string('room')->nullable();
            if (!Schema::hasColumn('classes', 'students')) $table->integer('students')->default(0);
            if (!Schema::hasColumn('classes', 'status')) $table->string('status')->default('Active');
        });
    }

    public function down(): void
    {
        Schema::table('classes', function (Blueprint $table) {
            $table->dropColumn(['generation', 'room', 'students', 'status']);
        });
    }
};
