@php
    $employee = $employee ?? null;
    $documentDate = $documentDate ?? now()->format('d/m/Y');
@endphp

<x-certificates.document :certificateNumber="$certificateNumber ?? null" :documentDate="$documentDate" :certificateType="$certificateType">
    <h2>شهادة إدارية</h2>
    <p>تشهد هذه المحكمة بأن السيد/ة <strong>{{ $employee->nom_complet ?? '' }}</strong> برقم التأجير <strong>{{ $employee->matricule ?? '' }}</strong> حامل/ة بطاقة التعريف الوطنية رقم <strong>{{ $employee->cin ?? '' }}</strong> يعمل بوظيفة <strong>{{ $employee->fonction ?? '' }}</strong> بمصلحة <strong>{{ $employee->service ?? '' }}</strong>.</p>
    <p>وحالته الإدارية هي <strong>{{ $employee->statut_administratif ?? '' }}</strong>، وتحررت هذه الشهادة بتاريخ <strong>{{ $documentDate }}</strong>.</p>
    <p>وهذه الشهادة صالحة للاستخدام الإداري فقط.</p>
</x-certificates.document>
