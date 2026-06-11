@php
    $employee = $employee ?? null;
    $documentDate = $documentDate ?? now()->format('d/m/Y');
@endphp

<x-certificates.document :certificateNumber="$certificateNumber ?? null" :documentDate="$documentDate" :certificateType="$certificateType">
    <h2>شهادة الأجرة</h2>
    <p>تشهد هذه المحكمة بأن السيد/ة <strong>{{ $employee->nom_complet ?? '' }}</strong> برقم التأجير <strong>{{ $employee->matricule ?? '' }}</strong> يشغل وظيفة <strong>{{ $employee->fonction ?? '' }}</strong> بمصلحة <strong>{{ $employee->service ?? '' }}</strong>.</p>
    <p>ويتقاضى الأجرة الشهرية وفقا للسلم <strong>{{ $employee->grade ?? '' }}</strong> طبقا للوائح الأجرة المعتمدة لدى إدارة المحكمة.</p>
    <p>وهذه الشهادة صدرت للعرض على من يهمه الأمر.</p>
</x-certificates.document>
