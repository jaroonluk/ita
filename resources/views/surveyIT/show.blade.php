@include('surveyIT.form', [
    'nameapps' => $nameapps,
    'recordId' => $survey->id,
    'idApps' => $survey->id_apps,
    'notice' => $notice ?? 'return',
    'lastUsed' => $lastUsed ?? null,
])
