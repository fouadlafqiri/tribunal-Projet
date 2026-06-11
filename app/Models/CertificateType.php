<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CertificateType extends Model
{
    protected $fillable = ['name', 'slug', 'description'];

    public function template()
    {
        return $this->hasOne(CertificateTemplate::class);
    }

    public function generatedCertificates()
    {
        return $this->hasMany(GeneratedCertificate::class);
    }
}
