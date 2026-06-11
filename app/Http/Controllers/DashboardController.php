<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\GeneratedCertificate;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search', '');
        
        $employees = Employee::query();
        
        if ($search) {
            $employees = $employees->where(function ($query) use ($search) {
                $query->where('nom_complet', 'LIKE', "%{$search}%")
                      ->orWhere('matricule', 'LIKE', "%{$search}%")
                      ->orWhere('cin', 'LIKE', "%{$search}%")
                      ->orWhere('service', 'LIKE', "%{$search}%")
                      ->orWhere('grade', 'LIKE', "%{$search}%");
            });
        }
        
        $employees = $employees->latest()->paginate(15);
        
        $stats = [
            'total_employees' => Employee::count(),
            'total_certificates' => GeneratedCertificate::count(),
        ];

        return view('dashboard.index', compact('employees', 'stats', 'search'));
    }

    public function employeeIndex()
    {
        return view('employee.dashboard');
    }
}
