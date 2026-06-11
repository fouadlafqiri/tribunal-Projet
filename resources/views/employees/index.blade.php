@extends('layouts.app')

@section('title', 'الموظفين')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3 mb-0">إدارة الموظفين</h1>
            <p class="text-muted">عرض جميع الموظفين، البحث، التصفية، والإجراءات السريعة.</p>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('admin.employees.create') }}" class="btn btn-success">
                <i class="fas fa-plus"></i> إضافة موظف جديد
            </a>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-lg-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form action="{{ route('admin.employees.index') }}" method="GET" class="row g-3 align-items-end">
                        <div class="col-md-5">
                            <label class="form-label">بحث</label>
                            <input type="text" name="search" class="form-control" value="{{ $search }}" placeholder="ابحث بالاسم، رقم التأجير، CIN أو القسم">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">الحالة الإدارية</label>
                            <select name="status" class="form-select">
                                <option value="">جميع الحالات</option>
                                @foreach($statuses as $item)
                                    <option value="{{ $item }}" {{ $status === $item ? 'selected' : '' }}>{{ $item }}</option>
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
            <h5 class="mb-0">قائمة الموظفين</h5>
            <span class="text-muted">إجمالي النتائج: {{ $employees->total() }}</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>الاسم</th>
                        <th>رقم التأجير</th>
                        <th>CIN</th>
                        <th>المنصب</th>
                        <th>المصلحة</th>
                        <th>الحالة</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($employees as $employee)
                    <tr>
                        <td>{{ $employee->nom_complet }}</td>
                        <td><span class="badge bg-light text-dark">{{ $employee->matricule }}</span></td>
                        <td>{{ $employee->cin }}</td>
                        <td>{{ $employee->fonction }}</td>
                        <td>{{ $employee->service }}</td>
                        <td>
                            <span class="badge" style="background-color: {{
                                $employee->statut_administratif == 'مثبت' ? '#198754' :
                                ($employee->statut_administratif == 'متدرب' ? '#0dcaf0' :
                                ($employee->statut_administratif == 'عقد' ? '#ffc107' : '#6c757d'))
                            }}; color: #fff;">
                                {{ $employee->statut_administratif }}
                            </span>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm" role="group">
                                <a href="{{ route('admin.employees.show', $employee) }}" class="btn btn-outline-primary" title="عرض">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.employees.edit', $employee) }}" class="btn btn-outline-warning" title="تعديل">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.employees.destroy', $employee) }}" method="POST" class="d-inline" onsubmit="return confirm('هل تريد حذف هذا الموظف؟');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            لا توجد بيانات للموظفين.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-light border-top">
            {{ $employees->links() }}
        </div>
    </div>
</div>
@endsection
