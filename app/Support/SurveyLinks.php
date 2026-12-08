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

        $file = '/var/www/html/public/scisurvey.php';
        $codeBefore = <<<PHP
require_once '{$file}';
survey_in(\$user, {$id});
PHP;

        $codeAfter = <<<PHP
require_once '{$file}';
survey_out(\$user, {$id});
PHP;

        $urlBefore = <<<PHP
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
if (empty(\$_SESSION['survey{$id}'])) {
    \$_SESSION['survey{$id}'] = 1;
    \$year = (new DateTime('now', new DateTimeZone('Asia/Bangkok')))->format('Y');
    header("Location: {$base}/surveyits/\$year/{$id}/".rawurlencode(base64_encode(\$user.'scita')));
    exit;
}
PHP;

        $urlAfter = <<<PHP
\$year = (new DateTime('now', new DateTimeZone('Asia/Bangkok')))->format('Y');
header("Location: {$base}/surveyitsb/\$year/{$id}/".rawurlencode(base64_encode(\$user.'scita')));
exit;
PHP;

        return [
            'before' => $before,
            'after' => $after,
            'test' => $base.'/surveyitsb/'.$year.'/'.$id.'/'.$demo,
            'code_before' => $codeBefore,
            'code_after' => $codeAfter,
            'url_before' => $urlBefore,
            'url_after' => $urlAfter,
        ];
    }
}
