<?php

namespace App\Http\Controllers;

use App\Models\SurveyIT;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    private const QUESTIONS = [
        'rating1' => 'ความถูกต้องของการทำงานระบบในภาพรวม',
        'rating2' => 'ความเหมาะสมในการออกแบบหน้าจอโดยภาพรวม',
        'rating3' => 'ระบบรองรับข้อมูลที่ตรงกับความต้องการ นำไปใช้ประโยชน์ได้',
        'rating4' => 'การให้คำปรึกษาและแก้ปัญหาสำหรับการใช้งาน',
    ];

    private const PEOPLE = [
        1 => 'บุคลากรประเภทวิชาการ',
        2 => 'บุคลากรประเภทสนับสนุน',
        3 => 'นักศึกษาระดับปริญญาตรี',
        4 => 'นักศึกษาระดับปริญญาโท',
        5 => 'นักศึกษาระดับปริญญาเอก',
        6 => 'บุคคลทั่วไป',
        7 => 'ผู้บริหาร',
    ];

    private const DEPARTMENTS = [
        0 => 'อื่นๆ',
        1 => 'สาขาวิชาคณิตศาสตร์',
        2 => 'สาขาวิชาเคมี',
        3 => 'สาขาวิชาจุลชีววิทยา',
        4 => 'สาขาวิชาชีวเคมี',
        5 => 'สาขาวิชาชีววิทยา',
        6 => 'สาขาวิชาฟิสิกส์',
        7 => 'สาขาวิชาวิทยาศาสตร์สิ่งแวดล้อม',
        8 => 'สาขาวิชาสถิติ',
        9 => 'สาขาวิชาวิทยาศาสตร์บูรณาการ',
        10 => 'กองบริหารงาน คณะวิทยาศาสตร์',
    ];

    public function index(Request $request)
    {
        $years = SurveyIT::query()
            ->where('status1', 1)
            ->whereNotNull('years')
            ->where('years', '!=', '')
            ->select('years')
            ->distinct()
            ->orderByDesc('years')
            ->pluck('years');

        $requested = $request->query('year');
        $requested = is_string($requested) ? $requested : '';
        $year = $years->contains($requested) ? $requested : $years->first();

        $empty = [
            'years' => $years,
            'year' => $year,
            'total' => 0,
            'overall' => ['avg' => null, 'percent' => null],
            'questions' => [],
            'people' => [],
            'departments' => [],
            'systems' => [],
            'facts' => [],
            'peopleLabels' => (object) self::PEOPLE,
            'departmentLabels' => (object) self::DEPARTMENTS,
            'questionLabels' => array_values(self::QUESTIONS),
        ];

        if ($year === null) {
            return view('report.dashboard', $empty);
        }

        $summary = SurveyIT::query()
            ->where('surveyscs.status1', 1)
            ->where('surveyscs.years', $year)
            ->selectRaw('COUNT(*) as total')
            ->selectRaw('AVG((rating1 + rating2 + rating3 + rating4) / 4) as avg_all')
            ->selectRaw('AVG(rating1) as rating1')
            ->selectRaw('AVG(rating2) as rating2')
            ->selectRaw('AVG(rating3) as rating3')
            ->selectRaw('AVG(rating4) as rating4')
            ->first();

        $total = (int) $summary->total;
        $base = SurveyIT::query()
            ->where('surveyscs.status1', 1)
            ->where('surveyscs.years', $year);

        $people = $this->slices(
            (clone $base)
                ->selectRaw('typepeple, COUNT(*) as total')
                ->groupBy('typepeple')
                ->orderByDesc('total')
                ->get(),
            'typepeple',
            self::PEOPLE,
            $total
        );

        $departments = $this->slices(
            (clone $base)
                ->selectRaw('departmentid, COUNT(*) as total')
                ->groupBy('departmentid')
                ->orderByDesc('total')
                ->get(),
            'departmentid',
            self::DEPARTMENTS,
            $total
        );

        $systems = (clone $base)
            ->leftJoin('tblapplications', 'tblapplications.id_apps', '=', 'surveyscs.id_apps')
            ->selectRaw('surveyscs.id_apps, tblapplications.nameapps, COUNT(*) as total')
            ->groupBy('surveyscs.id_apps', 'tblapplications.nameapps')
            ->orderByDesc('total')
            ->get()
            ->map(function ($row) use ($total) {
                $count = (int) $row->total;

                return [
                    'id' => $this->keyOf($row->id_apps),
                    'label' => $row->nameapps ?: 'ไม่ระบุระบบ',
                    'count' => $count,
                    'percent' => $total > 0 ? round($count / $total * 100, 1) : 0,
                ];
            })
            ->values()
            ->all();

        $questions = [];
        foreach (self::QUESTIONS as $column => $label) {
            $questions[] = array_merge(
                ['label' => $label],
                $this->score($summary->{$column})
            );
        }

        return view('report.dashboard', [
            'years' => $years,
            'year' => $year,
            'total' => $total,
            'overall' => $this->score($summary->avg_all),
            'questions' => $questions,
            'people' => $people,
            'departments' => $departments,
            'systems' => $systems,
            'facts' => $this->facts($base),
            'peopleLabels' => (object) self::PEOPLE,
            'departmentLabels' => (object) self::DEPARTMENTS,
            'questionLabels' => array_values(self::QUESTIONS),
        ]);
    }

    private function facts($base): array
    {
        return (clone $base)
            ->selectRaw('typepeple, departmentid, id_apps, COUNT(*) as total')
            ->selectRaw('SUM(CASE WHEN rating1 IS NOT NULL AND rating2 IS NOT NULL AND rating3 IS NOT NULL AND rating4 IS NOT NULL THEN (rating1 + rating2 + rating3 + rating4) / 4 END) as sum_all')
            ->selectRaw('SUM(CASE WHEN rating1 IS NOT NULL AND rating2 IS NOT NULL AND rating3 IS NOT NULL AND rating4 IS NOT NULL THEN 1 ELSE 0 END) as n_all')
            ->selectRaw('SUM(rating1) as s1, SUM(CASE WHEN rating1 IS NOT NULL THEN 1 ELSE 0 END) as n1')
            ->selectRaw('SUM(rating2) as s2, SUM(CASE WHEN rating2 IS NOT NULL THEN 1 ELSE 0 END) as n2')
            ->selectRaw('SUM(rating3) as s3, SUM(CASE WHEN rating3 IS NOT NULL THEN 1 ELSE 0 END) as n3')
            ->selectRaw('SUM(rating4) as s4, SUM(CASE WHEN rating4 IS NOT NULL THEN 1 ELSE 0 END) as n4')
            ->groupBy('typepeple', 'departmentid', 'id_apps')
            ->get()
            ->map(function ($row) {
                return [
                    'type' => $this->keyOf($row->typepeple),
                    'dept' => $this->keyOf($row->departmentid),
                    'app' => $this->keyOf($row->id_apps),
                    'n' => (int) $row->total,
                    'sumAll' => (float) ($row->sum_all ?? 0),
                    'nAll' => (int) $row->n_all,
                    's' => [
                        (float) ($row->s1 ?? 0),
                        (float) ($row->s2 ?? 0),
                        (float) ($row->s3 ?? 0),
                        (float) ($row->s4 ?? 0),
                    ],
                    'c' => [(int) $row->n1, (int) $row->n2, (int) $row->n3, (int) $row->n4],
                ];
            })
            ->values()
            ->all();
    }

    private function keyOf($value): string
    {
        if ($value === null || $value === '') {
            return '';
        }

        return is_numeric($value) ? (string) (int) $value : (string) $value;
    }

    private function score($avg): array
    {
        if ($avg === null) {
            return ['avg' => null, 'percent' => null];
        }

        $avg = (float) $avg;

        return [
            'avg' => round($avg, 2),
            'percent' => round($avg / 5 * 100, 2),
        ];
    }

    private function slices($rows, string $key, array $labels, int $total): array
    {
        return $rows->map(function ($row) use ($key, $labels, $total) {
            $id = $row->{$key};
            $count = (int) $row->total;
            $lookup = is_numeric($id) ? (int) $id : $id;

            return [
                'id' => $this->keyOf($id),
                'label' => $labels[$lookup] ?? 'ไม่ระบุ',
                'count' => $count,
                'percent' => $total > 0 ? round($count / $total * 100, 1) : 0,
            ];
        })->values()->all();
    }
}
