@php
    $employee = $employee ?? null;
    $documentDate = $documentDate ?? now()->format('d/m/Y');
@endphp

<x-certificates.document :certificateNumber="$certificateNumber ?? null" :documentDate="$documentDate" :certificateType="$certificateType">
    <h2>شهادة العمل</h2>
    <p>يشهد هذا المكتب بأن السيد/ة <strong>{{ $employee->nom_complet ?? '' }}</strong> برقم التأجير <strong>{{ $employee->matricule ?? '' }}</strong> ورقم البطاقة الوطنية <strong>{{ $employee->cin ?? '' }}</strong> يشغل حاليا منصب <strong>{{ $employee->fonction ?? '' }}</strong> بمصلحة <strong>{{ $employee->service ?? '' }}</strong> بالمحكمة الابتدائية.</p>
    <p>وقد تم توظيفه بتاريخ <strong>{{ $employee->date_embauche ? \Carbon\Carbon::parse($employee->date_embauche)->format('d/m/Y') : '' }}</strong>، ويعمل بانتظام حتى تاريخ تحرير هذه الشهادة.</p>
    <p>وتسلم هذه الشهادة بناء على طلبه للعمل بها لدى الجهات المعنية.</p>
</x-certificates.document>
