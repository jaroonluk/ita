<?php

namespace App\Support;

use ZipArchive;

class SuggestionDocument
{
    public static function make(string $heading, array $groups): string
    {
        $body = self::paragraph($heading, 36, true, '3A2C0A', 'FFF4CC');
        $body .= self::paragraph('คณะวิทยาศาสตร์ มหาวิทยาลัยขอนแก่น', 24, false, '6A5010');

        $total = 0;
        foreach ($groups as $group) {
            $total += count($group['items']);
        }
        $body .= self::paragraph('จำนวนข้อเสนอแนะ '.$total.' รายการ เรียงวันที่ล่าสุดไว้ก่อน', 22, false, '7B6840');
        $body .= self::paragraph('', 16);

        if ($groups === []) {
            $body .= self::paragraph('ไม่มีข้อเสนอแนะในปีที่เลือก', 24, false, '7B6840');
        }

        foreach ($groups as $group) {
            $body .= self::paragraph($group['name'], 32, true, '3A2C0A', 'FFF4CC');
            $number = 1;
            foreach ($group['items'] as $item) {
                $body .= self::paragraph($number.'.  ประเมินวันที่ '.$item['date'], 22, true, '8A5A00');
                $body .= self::paragraph($item['comment'], 24, false, '3A2C0A');
                $body .= self::paragraph('', 10);
                $number++;
            }
        }

        $document = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">'
            .'<w:body>'.$body
            .'<w:sectPr>'
            .'<w:pgSz w:w="11906" w:h="16838"/>'
            .'<w:pgMar w:top="1134" w:right="1134" w:bottom="1134" w:left="1134"/>'
            .'</w:sectPr></w:body></w:document>';

        return self::package($document);
    }

    private static function paragraph(string $text, int $size = 24, bool $bold = false, string $color = '3A2C0A', ?string $fill = null): string
    {
        $xml = '';
        $lines = preg_split("/\r\n|\n|\r/", $text) ?: [''];
        foreach ($lines as $line) {
            $shade = $fill ? '<w:shd w:val="clear" w:color="auto" w:fill="'.$fill.'"/>' : '';
            $weight = $bold ? '<w:b/><w:bCs/>' : '';
            $safe = htmlspecialchars($line, ENT_XML1 | ENT_QUOTES, 'UTF-8');
            $xml .= '<w:p><w:pPr><w:spacing w:after="40" w:line="276" w:lineRule="auto"/>'.$shade.'</w:pPr>'
                .'<w:r><w:rPr>'.$weight
                .'<w:color w:val="'.$color.'"/>'
                .'<w:sz w:val="'.$size.'"/><w:szCs w:val="'.$size.'"/>'
                .'<w:rFonts w:ascii="Leelawadee UI" w:hAnsi="Leelawadee UI" w:cs="Leelawadee UI" w:eastAsia="Leelawadee UI"/>'
                .'<w:lang w:val="th-TH"/>'
                .'</w:rPr><w:t xml:space="preserve">'.$safe.'</w:t></w:r></w:p>';
        }

        return $xml;
    }

    private static function package(string $document): string
    {
        $contentTypes = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            .'<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            .'<Default Extension="xml" ContentType="application/xml"/>'
            .'<Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/>'
            .'<Override PartName="/word/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.styles+xml"/>'
            .'</Types>';
        $rels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/>'
            .'</Relationships>';
        $documentRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            .'</Relationships>';
        $styles = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<w:styles xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">'
            .'<w:docDefaults><w:rPrDefault><w:rPr>'
            .'<w:rFonts w:ascii="Leelawadee UI" w:hAnsi="Leelawadee UI" w:cs="Leelawadee UI" w:eastAsia="Leelawadee UI"/>'
            .'<w:sz w:val="24"/><w:szCs w:val="24"/>'
            .'</w:rPr></w:rPrDefault></w:docDefaults></w:styles>';

        $path = tempnam(sys_get_temp_dir(), 'docx');
        $zip = new ZipArchive();
        $zip->open($path, ZipArchive::OVERWRITE);
        $zip->addFromString('[Content_Types].xml', $contentTypes);
        $zip->addFromString('_rels/.rels', $rels);
        $zip->addFromString('word/document.xml', $document);
        $zip->addFromString('word/_rels/document.xml.rels', $documentRels);
        $zip->addFromString('word/styles.xml', $styles);
        $zip->close();
        $bytes = (string) file_get_contents($path);
        unlink($path);

        return $bytes;
    }
}
