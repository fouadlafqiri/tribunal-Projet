<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('absence_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->onDelete('cascade');
            $table->string('duration')->comment('مدة الإجازة');
            $table->date('start_date')->comment('تاريخ بدء الإجازة');
            $table->text('reason')->comment('سبب الإجازة');
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending')->comment('حالة الطلب');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('absence_requests');
    }
};