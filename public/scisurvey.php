<?php

/**
 * ไฟล์กลางสำหรับทุกระบบ
 * เรียกจากระบบใดก็ส่งผู้ใช้มาที่เว็บประเมินนี้
 */
if (!defined('SCI_SURVEY_BASE')) {
    define('SCI_SURVEY_BASE', 'https://ita.sc.kku.ac.th');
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
        $year = (new DateTime('now', new DateTimeZone('Asia/Bangkok')))->format('Y');
        survey_go('/surveyits/'.$year.'/'.$appId.'/'.survey_token($user), $base);
    }

    /**
     * วางตอนใช้งานเสร็จ หรือก่อนออกจากระบบ
     */
    function survey_out($user, $appId, $base = null): void
    {
        $year = (new DateTime('now', new DateTimeZone('Asia/Bangkok')))->format('Y');
        survey_go('/surveyitsb/'.$year.'/'.$appId.'/'.survey_token($user), $base);
    }
}
