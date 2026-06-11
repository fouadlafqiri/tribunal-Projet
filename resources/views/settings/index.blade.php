@extends('layouts.app')

@section('title', 'الإعدادات')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">إعدادات النظام</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label for="court_name" class="form-label">اسم المحكمة</label>
                            <input type="text" class="form-control @error('court_name') is-invalid @enderror" 
                                   id="court_name" name="court_name" 
                                   value="{{ old('court_name', $settings['court_name'] ?? 'المحكمة الابتدائية') }}" required>
                            @error('court_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="chief_name" class="form-label">اسم رئيس كتابة الضبط</label>
                            <input type="text" class="form-control @error('chief_name') is-invalid @enderror" 
                                   id="chief_name" name="chief_name" 
                                   value="{{ old('chief_name', $settings['chief_name'] ?? 'رئيس كتابة الضبط') }}" required>
                            @error('chief_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="logo" class="form-label">شعار المحكمة</label>
                            <input type="file" class="form-control @error('logo') is-invalid @enderror" 
                                   id="logo" name="logo" accept="image/*">
                            @error('logo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">صيغة الملف: JPG, PNG. الحد الأقصى: 2MB</small>
                        </div>

                        <div class="card bg-light">
                            <div class="card-header">
                                <h6 class="mb-0">إدارة قوالب الشواهد</h6>
                            </div>
                            <div class="card-body">
                                <p class="text-muted">يمكنك تعديل قوالب الشواهد من هنا. استخدم الرموز التالية:</p>
                                @verbatim
                                <ul class="list-unstyled">
                                    <li><code>{{nom}}</code> - الاسم الكامل للموظف</li>
                                    <li><code>{{matricule}}</code> - رقم التأجير</li>
                                    <li><code>{{cin}}</code> - رقم CIN</li>
                                    <li><code>{{fonction}}</code> - المنصب</li>
                                    <li><code>{{service}}</code> - المصلحة</li>
                                    <li><code>{{grade}}</code> - السلم</li>
                                    <li><code>{{date}}</code> - التاريخ الحالي</li>
                                </ul>
                                @endverbatim
                                <a href="{{ route('admin.settings.templates') }}" class="btn btn-sm btn-primary mt-3">تعديل القوالب</a>
                            </div>
                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> حفظ الإعدادات
                            </button>
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> إلغاء
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
