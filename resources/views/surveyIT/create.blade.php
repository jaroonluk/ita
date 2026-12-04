@include('surveyIT.form', [
    'nameapps' => $nameapps,
    'recordId' => $lastInsertedId,
    'idApps' => $id_apps,
    'notice' => $notice ?? 'first',
    'lastUsed' => $lastUsed ?? null,
])
