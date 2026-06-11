@extends('layouts.app')

@section('title', 'إدارة الشواهد')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3 mb-0">إدارة الشواهد</h1>
            <p class="text-muted">عرض وتحميل جميع الشواهد المولّدة.</p>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-lg-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form action="{{ route('admin.certificates.index') }}" method="GET" class="row g-3 align-items-end">
                        <div class="col-md-5">
                            <label class="form-label">بحث (اسم الموظف، رقم التأجير)</label>
                            <input type="text" name="search" class="form-control" value="{{ $search ?? '' }}" placeholder="ابحث باسم الموظف أو رقم التأجير...">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">نوع الشهادة</label>
                            <select name="certificate_type_id" class="form-select">
                                <option value="">جميع الأنواع</option>
                                @foreach($certificateTypes as $type)
                                    <option value="{{ $type->id }}" {{ ($certificateTypeId ?? '') == $type->id ? 'selected' : '' }}>
                                        {{ $type->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 text-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search"></i> بحث
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
            <h5 class="mb-0">قائمة الشواهد المولّدة</h5>
            <span class="text-muted">إجمالي النتائج: {{ $certificates->total() }}</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>الموظف</th>
                        <th>رقم التأجير</th>
                        <th>نوع الشهادة</th>
                        <th>تاريخ الإنشاء</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($certificates as $cert)
                    <tr>
                        <td>{{ $cert->id }}</td>
                        <td>{{ $cert->employee->nom_complet ?? 'موظف محذوف' }}</td>
                        <td><span class="badge bg-light text-dark">{{ $cert->employee->matricule ?? '--' }}</span></td>
                        <td>{{ $cert->certificateType->name ?? 'نوع محذوف' }}</td>
                        <td>{{ $cert->created_at?->format('d/m/Y H:i') ?? '--/--/---- --:--' }}</td>
                        <td>
                            <div class="btn-group btn-group-sm" role="group">
                                <button type="button" class="btn btn-outline-info" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#certModal{{ $cert->id }}"
                                        title="تفاصيل النوع">
                                    <i class="fas fa-info-circle"></i>
                                </button>
                                <a href="{{ route('admin.certificates.print', $cert) }}" 
                                   class="btn btn-outline-primary" target="_blank" title="معاينة">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.certificates.download', $cert) }}" 
                                   class="btn btn-outline-success" title="تحميل PDF">
                                    <i class="fas fa-download"></i>
                                </a>
                            </div>
                        </td>
                        <!-- Modal for Certificate Details -->
                        <div class="modal fade" id="certModal{{ $cert->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">تفاصيل نوع الشهادة</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body text-end">
                                        <p><strong>اسم الشهادة:</strong> {{ $cert->certificateType->name }}</p>
                                        <p><strong>الوصف:</strong> {{ $cert->certificateType->description ?? 'لا يوجد وصف' }}</p>
                                        <hr>
                                        <p><strong>الموظف:</strong> {{ $cert->employee->nom_complet }}</p>
                                        <p><strong>تاريخ الاستخراج:</strong> {{ $cert->created_at->format('d/m/Y') }}</p>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            لا توجد شواهد مولّدة بعد.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-light border-top">
            {{ $certificates->appends(request()->query())->links() }}
        </div>
    </div>
</div>
@endsection
