<?php

namespace Database\Seeders;

use App\Models\CertificateType;
use App\Models\Employee;
use App\Models\GeneratedCertificate;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Log;

class GeneratedCertificatesSeeder extends Seeder
{
    public function run(): void
    {
        $employees = Employee::all();
        $types = CertificateType::with('template')->get();

        if ($employees->isEmpty() || $types->isEmpty()) {
            return;
        }

        $created = 0;

        foreach ($employees as $employee) {
            foreach ($types as $type) {
                $exists = GeneratedCertificate::where('employee_id', $employee->id)
                    ->where('certificate_type_id', $type->id)
                    ->exists();

                if ($exists) {
                    continue;
                }

                $content = '[محتوى وهمي]';

                if ($type->template) {
                    $replacements = [
                        '{{nom}}' => $employee->nom_complet,
                        '{{matricule}}' => $employee->matricule,
                        '{{cin}}' => $employee->cin,
                        '{{fonction}}' => $employee->fonction,
                        '{{service}}' => $employee->service,
                        '{{grade}}' => $employee->grade,
                        '{{telephone}}' => $employee->telephone ?? '',
                        '{{statut_administratif}}' => $employee->statut_administratif,
                        '{{date}}' => now()->format('d/m/Y'),
                        '{{date_embauche}}' => optional($employee->date_embauche)->format('d/m/Y'),
                    ];

                    $content = str_replace(
                        array_keys($replacements),
                        array_values($replacements),
                        $type->template->content
                    );
                }

                GeneratedCertificate::create([
                    'employee_id' => $employee->id,
                    'certificate_type_id' => $type->id,
                    'content' => $content,
                    'generated_at' => now(),
                ]);

                $created++;
            }
        }

        Log::info("Generated {$created} certificates.");
    }
}
