<?php

namespace App\View\Components;

use Illuminate\View\Component;

class CertificateDocument extends Component
{
    public $certificateNumber;
    public $documentDate;
    public $certificateType;
    public $content;

    public function __construct($certificateNumber = null, $documentDate = null, $certificateType = null, $content = null)
    {
        $this->certificateNumber = $certificateNumber;
        $this->documentDate = $documentDate;
        $this->certificateType = $certificateType;
        $this->content = $content;
    }

    public function render()
    {
        return view('certificates.document');
    }
}
