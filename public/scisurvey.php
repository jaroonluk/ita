<?php

/**
 * ไฟล์กลางสำหรับทุกระบบ
 * ที่อยู่เว็บประเมินอ่านจาก APP_URL ในไฟล์ .env ของโปรเจกต์นี้
 */
if (!defined('SCI_SURVEY_BASE')) {
    $surveyBase = 'https://ita.sc.kku.ac.th';
    $envFile = dirname(__DIR__).'/.env';
    if (is_readable($envFile)) {
        $envLines = file($envFile, FILE_IGNORE_NEW_LINES) ?: [];
        foreach ($envLines as $envLine) {
            $envLine = trim($envLine);
            if ($envLine === '' || $envLine[0] === '#' || !str_starts_with($envLine, 'APP_URL=')) {
                continue;
            }
            $surveyBase = trim(substr($envLine, 8), " \t\"'");
            break;
        }
    }
    define('SCI_SURVEY_BASE', rtrim($surveyBase, '/'));
}

if (!function_exists('survey_in')) {
    function survey_go(string $path, ?string $base = null): void
    {
        $root = rtrim($base !== null && $base !== '' ? $base : SCI_SURVEY_BASE, '/');
        $url = $root.'/'.ltrim($path, '/');
        if (!headers_sent()) {
            header('Location: '.$url);
            exit;
        }

        $safe = htmlspecialchars($url, ENT_QUOTES, 'UTF-8');
        echo '<meta http-equiv="refresh" content="0;url='.$safe.'">';
        exit;
    }

    function survey_token($user): string
    {
        return rawurlencode(base64_encode($user.'scita'));
    }

    /**
     * วางที่หน้าแรกหลังเข้าสู่ระบบ
     * ครั้งแรกของปียังไม่เปิดแบบประเมิน
     */
    function survey_in($user, $appId, $base = null): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        $key = 'survey'.$appId;
        if (!empty($_SESSION[$key])) {
            return;
        }

        $_SESSION[$key] = 1;
        survey_go('/surveyits/'.date('Y').'/'.$appId.'/'.survey_token($user), $base);
    }

    /**
     * วางตอนใช้งานเสร็จ หรือก่อนออกจากระบบ
     */
    function survey_out($user, $appId, $base = null): void
    {
        survey_go('/surveyitsb/'.date('Y').'/'.$appId.'/'.survey_token($user), $base);
    }
}
