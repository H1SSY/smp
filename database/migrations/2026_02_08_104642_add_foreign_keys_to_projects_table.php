<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            // Сначала добавляем столбцы, если их нет
            
            // if (!Schema::hasColumn('projects', 'stage_id')) {
            //     $table->foreignId('stage_id')->nullable()->after('is_close');
            // }
            // if (!Schema::hasColumn('projects', 'status_id')) {
            //     $table->foreignId('status_id')->nullable()->after('stage_id');
            // }
            if (!Schema::hasColumn('projects', 'performer_id')) {
                $table->foreignId('performer_id')->nullable();
            }
            if (!Schema::hasColumn('projects', 'customer_id')) {
                $table->unsignedBigInteger('customer_id')->nullable();
            }
            
            // Добавляем внешние ключи
            // $table->foreign('stage_id')->references('id')->on('stages')->nullOnDelete();
            // $table->foreign('status_id')->references('id')->on('statuses')->nullOnDelete();
            // $table->foreign('performer_id')->references('id')->on('performers')->nullOnDelete();
            
            $table->index('customer_id', 'project_customer_idx');
            $table->foreign('customer_id', 'project_customer_fk')->on('customers')->references('id');

            $table->index('performer_id', 'project_performer_idx');
            $table->foreign('performer_id', 'project_performer_fk')->on('performers')->references('id');
         });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            // $table->dropForeign(['stage_id']);
            // $table->dropForeign(['status_id']);
            $table->dropForeign(['performer_id']);
            $table->dropForeign(['customer_id']);
        });
    }
};