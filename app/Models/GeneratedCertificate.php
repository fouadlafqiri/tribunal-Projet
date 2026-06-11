<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GeneratedCertificate extends Model
{
    protected $fillable = [
        'employee_id',
        'certificate_type_id',
        'content',
        'file_path',
        'generated_at',
    ];

    protected $casts = [
        'generated_at' => 'datetime',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function certificateType()
    {
        return $this->belongsTo(CertificateType::class);
    }
}
