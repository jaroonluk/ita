<?php

namespace App\Support;

use App\Models\tblapplication;

class SurveyLinks
{
    public static function for(tblapplication $application): array
    {
        $base = 'https://ita.sc.kku.ac.th';
        $year = \Illuminate\Support\Carbon::now('Asia/Bangkok')->year;
        $id = $application->id_apps;
        $demo = base64_encode('demoscita');

        $before = $base.'/surveyits/'.$year.'/'.$id.'/$encodedString';
        $after = $base.'/surveyitsb/'.$year.'/'.$id.'/$encodedString';

        $file = str_replace('\\', '/', public_path('scisurvey.php'));
        $codeBefore = <<<PHP
require_once '{$file}';
survey_in(\$user, {$id});
PHP;

        $codeAfter = <<<PHP
require_once '{$file}';
survey_out(\$user, {$id});
PHP;

        return [
            'before' => $before,
            'after' => $after,
            'test' => $base.'/surveyitsb/'.$year.'/'.$id.'/'.$demo,
            'code_before' => $codeBefore,
            'code_after' => $codeAfter,
        ];
    }
}
