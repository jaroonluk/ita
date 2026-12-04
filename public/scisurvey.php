<?php

/**
 * ไฟล์กลางสำหรับทุกระบบ
 * แก้ที่อยู่เซิร์ฟเวอร์ประเมินได้ที่บรรทัดนี้ที่เดียว
 */
const SCI_SURVEY_BASE = 'http://127.0.0.1:8000';

if (!function_exists('survey_in')) {
    function survey_go(string $path): void
    {
        $url = SCI_SURVEY_BASE.$path;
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
    function survey_in($user, $appId): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        $key = 'survey'.$appId;
        if (!empty($_SESSION[$key])) {
            return;
        }

        $_SESSION[$key] = 1;
        survey_go('/surveyits/'.date('Y').'/'.$appId.'/'.survey_token($user));
    }

    /**
     * วางตอนใช้งานเสร็จ หรือก่อนออกจากระบบ
     */
    function survey_out($user, $appId): void
    {
        survey_go('/surveyitsb/'.date('Y').'/'.$appId.'/'.survey_token($user));
    }
}
