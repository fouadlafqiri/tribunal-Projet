@php
    $employee = $employee ?? null;
    $documentDate = $documentDate ?? now()->format('d/m/Y');
@endphp

<x-certificates.document :certificateNumber="$certificateNumber ?? null" :documentDate="$documentDate" :certificateType="$certificateType">
    <h2>شهادة استئناف العمل</h2>
    <p>تشهد هذه المحكمة بأن السيد/ة <strong>{{ $employee->nom_complet ?? '' }}</strong> برقم التأجير <strong>{{ $employee->matricule ?? '' }}</strong> سيستأنف عمله ابتداءً من تاريخ <strong>{{ $documentDate }}</strong> بعد انتهاء فترة الغياب المصرح بها.</p>
    <p>وقد سبق أن شغل الوظيفة في مصلحة <strong>{{ $employee->service ?? '' }}</strong> بالترخيص الإداري.</p>
</x-certificates.document>
