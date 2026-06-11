<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('nom_complet')->comment('الاسم الكامل بالعربية');
            $table->string('matricule')->unique()->comment('رقم التأجير');
            $table->string('cin')->unique()->comment('CIN');
            $table->date('date_naissance')->comment('تاريخ الازدياد');
            $table->date('date_embauche')->comment('تاريخ التوظيف');
            $table->string('fonction')->comment('المنصب');
            $table->string('service')->comment('المصلحة');
            $table->string('grade')->comment('السلم');
            $table->string('telephone')->nullable()->comment('الهاتف');
            $table->enum('statut_administratif', ['مثبت', 'متدرب', 'عقد', 'متقاعد'])->default('مثبت')->comment('الحالة الإدارية');
            $table->string('photo')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
