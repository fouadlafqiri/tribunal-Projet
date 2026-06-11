<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $employees = [
            [
                'nom_complet' => 'محمد علي الحسني',
                'matricule' => '001',
                'cin' => 'AB123456',
                'date_naissance' => Carbon::createFromDate(1985, 5, 15),
                'date_embauche' => Carbon::createFromDate(2015, 1, 1),
                'fonction' => 'قاضي',
                'service' => 'الدائرة المدنية',
                'grade' => 'السلم 11',
                'telephone' => '0612345678',
                'statut_administratif' => 'مثبت',
                'photo' => 'employee-1.svg',
            ],
            [
                'nom_complet' => 'فاطمة حسن العاملي',
                'matricule' => '002',
                'cin' => 'CD234567',
                'date_naissance' => Carbon::createFromDate(1990, 8, 22),
                'date_embauche' => Carbon::createFromDate(2018, 3, 15),
                'fonction' => 'كاتب ضبط',
                'service' => 'كتابة الضبط',
                'grade' => 'السلم 8',
                'telephone' => '0687654321',
                'statut_administratif' => 'مثبت',
                'photo' => 'employee-2.svg',
            ],
            [
                'nom_complet' => 'علي محمود البصري',
                'matricule' => '003',
                'cin' => 'EF345678',
                'date_naissance' => Carbon::createFromDate(1988, 3, 10),
                'date_embauche' => Carbon::createFromDate(2016, 6, 1),
                'fonction' => 'محقق',
                'service' => 'الدائرة الجنائية',
                'grade' => 'السلم 9',
                'telephone' => '0698765432',
                'statut_administratif' => 'مثبت',
                'photo' => 'employee-3.svg',
            ],
            [
                'nom_complet' => 'ليلى عبد الله الزهراني',
                'matricule' => '004',
                'cin' => 'GH456789',
                'date_naissance' => Carbon::createFromDate(1992, 11, 8),
                'date_embauche' => Carbon::createFromDate(2019, 9, 1),
                'fonction' => 'سكرتيرة',
                'service' => 'الإدارة',
                'grade' => 'السلم 5',
                'telephone' => '0654321987',
                'statut_administratif' => 'متدرب',
                'photo' => 'employee-4.svg',
            ],
            [
                'nom_complet' => 'خالد سالم المغربي',
                'matricule' => '005',
                'cin' => 'IJ567890',
                'date_naissance' => Carbon::createFromDate(1987, 7, 20),
                'date_embauche' => Carbon::createFromDate(2014, 2, 1),
                'fonction' => 'مستشار قانوني',
                'service' => 'المراجع القانونية',
                'grade' => 'السلم 10',
                'telephone' => '0612987654',
                'statut_administratif' => 'مثبت',
                'photo' => 'employee-5.svg',
            ],
            [
                'nom_complet' => 'أم الخير حسيبة بن سليم',
                'matricule' => '006',
                'cin' => 'KL678901',
                'date_naissance' => Carbon::createFromDate(1995, 2, 14),
                'date_embauche' => Carbon::createFromDate(2021, 1, 15),
                'fonction' => 'موظفة إدارية',
                'service' => 'الموارد البشرية',
                'grade' => 'السلم 4',
                'telephone' => '0687123456',
                'statut_administratif' => 'عقد',
                'photo' => 'employee-6.svg',
            ],
        ];

        foreach ($employees as $employee) {
            Employee::create($employee);
        }
    }
}
