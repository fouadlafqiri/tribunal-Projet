@php
    $employee = $employee ?? null;
    $documentDate = $documentDate ?? now()->format('d/m/Y');
@endphp

<x-certificates.document :certificateNumber="$certificateNumber ?? null" :documentDate="$documentDate" :certificateType="$certificateType">
    <h2>الشهادة الجماعية للخدمة</h2>
    <p>تشهد هذه المحكمة بأن السيد/ة <strong>{{ $employee->nom_complet ?? '' }}</strong> برقم التأجير <strong>{{ $employee->matricule ?? '' }}</strong> يعمل بالمحكمة منذ تاريخ <strong>{{ $employee->date_embauche ? \Carbon\Carbon::parse($employee->date_embauche)->format('d/m/Y') : '' }}</strong> ويستمر في العمل إلى غاية تاريخ تحرير هذه الشهادة.</p>
    <p>وقد قُدمت هذه الشهادة لأغراض التأكيد على مدة الخدمة.</p>
</x-certificates.document>
