@extends('layouts.app')

@section('title', __('messages.title.dashboard'))

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
                <div>
                    <h1 class="h2 mb-1">{{ __('messages.title.dashboard') }}</h1>
                    <p class="text-muted mb-0">{{ __('messages.dashboard.subtitle') }}</p>
                </div>
                <a href="{{ route('admin.employees.create') }}" class="btn btn-success">
                    <i class="fas fa-plus"></i> {{ __('messages.employees.create') }}
                </a>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-12">
            <form action="{{ route('admin.dashboard') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-sm-8">
                    <input type="text" name="search" class="form-control form-control-lg border-success" placeholder="{{ __('messages.dashboard.search_placeholder') }}" value="{{ $search }}">
                </div>
                <div class="col-sm-4 d-flex justify-content-sm-end">
                    <button type="submit" class="btn btn-success btn-lg">
                        <i class="fas fa-search"></i> {{ __('messages.dashboard.search') }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-6 col-xl-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3">
                        <div class="icon-box bg-success">
                            <i class="fas fa-users text-white"></i>
                        </div>
                        <div>
                            <p class="text-muted mb-1">{{ __('messages.stats.total_employees') }}</p>
                            <h3 class="mb-0">{{ $stats['total_employees'] }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3">
                        <div class="icon-box bg-success">
                            <i class="fas fa-certificate text-white"></i>
                        </div>
                        <div>
                            <p class="text-muted mb-1">{{ __('messages.stats.total_certificates') }}</p>
                            <h3 class="mb-0">{{ $stats['total_certificates'] }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-success text-white border-0">
            <div class="d-flex justify-content-between align-items-center flex-column flex-md-row gap-3">
                <div>
                    <h5 class="mb-1">{{ __('messages.employees.list') }}</h5>
                    <p class="mb-0 text-white-75">{{ __('messages.dashboard.subtitle') }}</p>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="row g-4">
                @forelse($employees as $employee)
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <div class="card employee-card h-100 border-0 shadow-sm text-center">
                        <div class="card-body p-4">
                            <div class="employee-avatar mx-auto mb-3 overflow-hidden">
                                <img src="{{ asset($employee->photo ? 'images/employees/' . $employee->photo : 'images/employees/default-avatar.svg') }}" alt="{{ $employee->nom_complet }}" class="img-fluid">
                            </div>
                            <h5 class="employee-name mb-1">{{ $employee->nom_complet }}</h5>
                            <div class="mb-3">
                                <span class="badge status-badge" style="background-color: {{
                                    $employee->statut_administratif === 'مثبت' ? '#198754' :
                                    ($employee->statut_administratif === 'متدرب' ? '#0dcaf0' :
                                    ($employee->statut_administratif === 'عقد' ? '#ffc107' : '#6c757d'))
                                }}; color: #fff;">
                                    {{ $employee->statut_administratif }}
                                </span>
                            </div>
                            <div class="collapse" id="employeeDetails{{ $employee->id }}">
                                <div class="employee-meta text-muted small">
                                    <div>
                                        <span class="fw-semibold">{{ __('messages.employees.position') }}</span>
                                        <span>{{ $employee->fonction }}</span>
                                    </div>
                                    <div>
                                        <span class="fw-semibold">{{ __('messages.employees.matricule') }}</span>
                                        <span>{{ $employee->matricule }}</span>
                                    </div>
                                    <div>
                                        <span class="fw-semibold">{{ __('messages.employees.cin') }}</span>
                                        <span>{{ $employee->cin }}</span>
                                    </div>
                                    <div>
                                        <span class="fw-semibold">{{ __('messages.employees.service') }}</span>
                                        <span>{{ $employee->service }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-footer employee-actions bg-white border-0 pt-0 pb-4 px-4">
                            <button class="btn btn-success btn-sm w-100 mb-3"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#employeeDetails{{ $employee->id }}"
                                    aria-expanded="false"
                                    aria-controls="employeeDetails{{ $employee->id }}">
                                <i class="fas fa-chevron-down"></i> المزيد
                            </button>

                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('admin.employees.show', $employee) }}" class="btn btn-outline-success btn-sm action-btn" title="{{ __('messages.employees.view') }}">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.employees.edit', $employee) }}" class="btn btn-outline-secondary btn-sm action-btn" title="{{ __('messages.employees.edit') }}">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.employees.destroy', $employee) }}" method="POST" class="d-inline" onsubmit="return confirm('{{ __('messages.employees.confirm_delete', ['name' => $employee->nom_complet]) }}');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm action-btn" title="{{ __('messages.employees.delete') }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div class="text-center text-muted py-5">
                        <i class="fas fa-inbox fa-2x mb-3"></i>
                        <p class="mb-0">{{ __('messages.employees.no_data') }}</p>
                    </div>
                </div>
                @endforelse
            </div>
        </div>
        @if($employees->hasPages())
        <div class="card-footer bg-light border-top">
            {{ $employees->links() }}
        </div>
        @endif
    </div>
</div>

<style>
    .icon-box {
        width: 60px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-size: 28px;
    }

    .employee-card {
        border-radius: 8px;
        overflow: hidden;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }

    .employee-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 18px 45px rgba(0, 0, 0, 0.1) !important;
    }

    .employee-avatar {
        width: 96px;
        height: 96px;
        background: #f5fdf8;
        border: 2px solid #e6f3ea;
        border-radius: 8px;
    }

    .employee-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .employee-name {
        font-size: 1rem;
        font-weight: 700;
        line-height: 1.35;
    }

    .status-badge {
        color: #fff;
        padding: 0.55rem 0.85rem;
        border-radius: 999px;
        font-size: 0.8rem;
    }

    .employee-meta {
        display: grid;
        gap: 0.45rem;
        margin-top: 0.75rem;
    }

    .employee-meta div {
        display: flex;
        flex-direction: column;
        gap: 0.1rem;
        padding-top: 0.45rem;
        border-top: 1px solid #eef3ef;
    }

    .employee-actions .action-btn {
        width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        padding: 0;
    }
</style>
@endsection
