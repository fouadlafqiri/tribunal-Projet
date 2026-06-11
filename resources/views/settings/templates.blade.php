@extends('layouts.app')

@section('title', 'قوالب الشواهد')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0">قوالب الشواهد</h5>
                        <p class="text-muted mb-0">يمكنك تعديل نصوص قوالب الشواهد الرسمية هنا.</p>
                    </div>
                    <a href="{{ route('admin.settings.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-right"></i> العودة للإعدادات
                    </a>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <strong>ملاحظة:</strong> استخدم المتغيرات التالية داخل القوالب:
                        <ul class="mb-0 mt-2">
                            <li><code>{{ '{{nom}}' }}</code> - الاسم الكامل</li>
                            <li><code>{{ '{{matricule}}' }}</code> - رقم التأجير</li>
                            <li><code>{{ '{{cin}}' }}</code> - رقم CIN</li>
                            <li><code>{{ '{{fonction}}' }}</code> - المنصب</li>
                            <li><code>{{ '{{service}}' }}</code> - المصلحة</li>
                            <li><code>{{ '{{grade}}' }}</code> - السلم</li>
                            <li><code>{{ '{{statut_administratif}}' }}</code> - الحالة الإدارية</li>
                            <li><code>{{ '{{date}}' }}</code> - التاريخ الحالي</li>
                            <li><code>{{ '{{date_embauche}}' }}</code> - تاريخ التوظيف</li>
                        </ul>
                    </div>

                    @foreach($types as $type)
                        <div class="card mb-4">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">{{ $type->name }}</h6>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('admin.settings.templates.update', $type->template) }}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <label class="form-label">نص القالب</label>
                                        <textarea name="content" rows="8" class="form-control">{{ old('content', $type->template?->content) }}</textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> حفظ القالب
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
