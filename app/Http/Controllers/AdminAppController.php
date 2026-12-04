<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\SurveyIT;
use App\Models\tblapplication;
use App\Support\SuggestionDocument;
use App\Support\SurveyLinks;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class AdminAppController extends Controller
{
    public function index()
    {
        Admin::seedFromEnv();

        $applications = tblapplication::query()->orderBy('id_apps')->get();

        return view('admin.index', [
            'applications' => $applications,
        ]);
    }

    public function comments(Request $request)
    {
        $years = SurveyIT::query()
            ->whereNotNull('years')
            ->where('years', '!=', '')
            ->distinct()
            ->pluck('years')
            ->map(fn ($value) => trim((string) $value))
            ->filter()
            ->unique()
            ->sortByDesc(fn ($value) => (int) $value)
            ->values();

        $requested = is_string($request->query('year')) ? $request->query('year') : '';
        $year = $years->contains($requested) ? $requested : $years->first();

        $apps = tblapplication::query()->orderBy('id_apps')->get();
        $counts = collect();
        $comments = collect();

        if ($year !== null) {
            $counts = SurveyIT::query()
                ->where('status1', 1)
                ->where('years', $year)
                ->selectRaw('id_apps, COUNT(*) as total')
                ->selectRaw("SUM(CASE WHEN comment IS NOT NULL AND TRIM(comment) <> '' THEN 1 ELSE 0 END) as comments")
                ->groupBy('id_apps')
                ->get()
                ->keyBy(fn ($row) => (string) $row->id_apps);

            $comments = SurveyIT::query()
                ->where('status1', 1)
                ->where('years', $year)
                ->whereNotNull('comment')
                ->whereRaw("TRIM(comment) <> ''")
                ->orderByDesc('updated_at')
                ->orderByDesc('id')
                ->get(['id', 'id_apps', 'comment', 'updated_at']);
        }

        $systems = $apps->map(function ($app) use ($counts) {
            $row = $counts->get((string) $app->id_apps);

            return [
                'id' => (string) $app->id_apps,
                'name' => $app->nameapps ?: 'ไม่ระบุระบบ',
                'total' => (int) ($row->total ?? 0),
                'comments' => (int) ($row->comments ?? 0),
            ];
        });

        $known = $systems->pluck('id');
        foreach ($counts as $id => $row) {
            if ($known->contains((string) $id)) {
                continue;
            }
            $systems->push([
                'id' => (string) $id,
                'name' => 'ไม่ระบุระบบ',
                'total' => (int) $row->total,
                'comments' => (int) $row->comments,
            ]);
        }

        $max = (int) $systems->max('comments');
        $systems = $systems
            ->map(function ($system) use ($max) {
                $system['level'] = $this->commentLevel($system['comments'], $max);
                $system['width'] = $max > 0 ? round($system['comments'] / $max * 100, 1) : 0;

                return $system;
            })
            ->sortBy([
                ['comments', 'desc'],
                ['name', 'asc'],
            ])
            ->values();

        $names = $systems->pluck('name', 'id');
        $onlyApp = is_string($request->query('app')) ? $request->query('app') : '';
        $items = $comments->map(function ($row) use ($names) {
            $id = (string) $row->id_apps;

            return [
                'id' => $row->id,
                'app' => $id,
                'name' => $names->get($id, 'ไม่ระบุระบบ'),
                'date' => $this->thaiDate($row->updated_at),
                'comment' => trim((string) $row->comment),
            ];
        })->filter(function ($item) use ($onlyApp) {
            return $onlyApp === '' || $item['app'] === $onlyApp;
        })->values();

        $groups = [];
        foreach ($items as $item) {
            if (!isset($groups[$item['app']])) {
                $groups[$item['app']] = [
                    'id' => $item['app'],
                    'name' => $item['name'],
                    'items' => [],
                ];
            }
            $groups[$item['app']]['items'][] = $item;
        }
        $groups = array_values($groups);

        $yearTotals = SurveyIT::query()
            ->where('status1', 1)
            ->whereNotNull('years')
            ->where('years', '!=', '')
            ->whereNotNull('comment')
            ->whereRaw("TRIM(comment) <> ''")
            ->selectRaw('TRIM(years) as years, COUNT(*) as comments')
            ->groupByRaw('TRIM(years)')
            ->pluck('comments', 'years');

        return view('admin.comments', [
            'year' => $year,
            'years' => $years,
            'yearTotals' => $yearTotals,
            'systems' => $systems,
            'items' => $items,
            'groups' => $groups,
            'withComments' => $systems->where('comments', '>', 0)->count(),
            'withoutComments' => $systems->where('comments', 0)->count(),
        ]);
    }

    public function exportComments(Request $request)
    {
        $page = $this->comments($request);
        $data = $page->getData();
        $year = $data['year'] ?? null;
        if ($year === null) {
            return redirect()->route('admin.comments')->with('error', 'ยังไม่มีข้อเสนอแนะให้ส่งออก');
        }

        $buddhist = (int) $year + 543;
        $onlyName = count($data['groups']) === 1 && $request->filled('app')
            ? $data['groups'][0]['name']
            : '';
        $heading = 'ข้อคิดเห็นเพิ่มเติม ปี พ.ศ. '.$buddhist.($onlyName !== '' ? ' ระบบ'.$onlyName : '');
        $bytes = SuggestionDocument::make($heading, $data['groups']);
        $download = 'suggestions-'.$buddhist.'.docx';
        $display = 'ข้อเสนอแนะ-'.$buddhist.($onlyName !== '' ? '-'.$onlyName : '').'.docx';
        $display = str_replace(['\\', '/', ':', '*', '?', '"', '<', '>', '|'], ' ', $display);

        return response($bytes, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'Content-Disposition' => 'attachment; filename="'.$download.'"; filename*=UTF-8\'\''.rawurlencode($display),
        ]);
    }

    public function admins()
    {
        Admin::seedFromEnv();

        return view('admin.admins', [
            'admins' => Admin::query()->orderBy('email')->get(),
        ]);
    }

    public function toggle(tblapplication $application)
    {
        $application->satatus = (int) $application->satatus === 0 ? 1 : 0;
        $application->save();

        $state = (int) $application->satatus === 0 ? 'เปิดใช้งาน' : 'ปิดใช้งาน';

        return redirect()->route('admin.apps.index')->with('success', $application->nameapps.' ถูกปรับเป็น'.$state);
    }

    public function show(tblapplication $application)
    {
        return view('admin.show', [
            'application' => $application,
            'link' => SurveyLinks::for($application),
        ]);
    }

    public function create()
    {
        return view('admin.form', ['application' => new tblapplication(['satatus' => 0])]);
    }

    public function store(Request $request)
    {
        $application = tblapplication::query()->create($this->validated($request));

        return redirect()->route('admin.apps.show', $application)->with('success', 'เพิ่มระบบเรียบร้อยแล้ว');
    }

    public function edit(tblapplication $application)
    {
        return view('admin.form', ['application' => $application]);
    }

    public function update(Request $request, tblapplication $application)
    {
        $application->update($this->validated($request));

        return redirect()->route('admin.apps.index')->with('success', 'บันทึกการแก้ไขเรียบร้อยแล้ว');
    }

    public function destroy(tblapplication $application)
    {
        $application->delete();

        return redirect()->route('admin.apps.index')->with('success', 'ลบระบบเรียบร้อยแล้ว');
    }

    public function storeAdmin(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:255', Rule::unique('admins', 'email')],
            'name' => ['nullable', 'string', 'max:255'],
        ]);

        Admin::query()->create([
            'email' => strtolower($data['email']),
            'name' => $data['name'] ?: $data['email'],
        ]);

        return redirect()->route('admin.admins.index')->with('success', 'เพิ่มผู้ดูแลเรียบร้อยแล้ว');
    }

    public function destroyAdmin(Admin $admin)
    {
        if (Admin::query()->count() <= 1) {
            return redirect()->route('admin.admins.index')->with('error', 'ต้องมีผู้ดูแลอย่างน้อย 1 คน');
        }

        if (strtolower($admin->email) === strtolower((string) session('admin_email')) && Admin::query()->count() <= 1) {
            return redirect()->route('admin.admins.index')->with('error', 'ไม่สามารถลบผู้ดูแลคนสุดท้ายได้');
        }

        $admin->delete();

        return redirect()->route('admin.admins.index')->with('success', 'ลบผู้ดูแลเรียบร้อยแล้ว');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'nameapps' => ['required', 'string', 'max:255'],
            'URL' => ['required', 'string', 'max:255'],
            'satatus' => ['required', Rule::in(['0', '1'])],
        ]);

        $data['satatus'] = (int) $data['satatus'];

        return $data;
    }

    private function commentLevel(int $count, int $max): string
    {
        if ($count === 0 || $max === 0) {
            return 'none';
        }
        if ($count === $max) {
            return 'many';
        }

        $ratio = $count / $max;

        return $ratio >= 0.34 ? 'mid' : 'few';
    }

    private function thaiDate($value): string
    {
        if ($value === null || $value === '') {
            return '—';
        }

        $date = Carbon::parse($value)->timezone('Asia/Bangkok');
        $months = [
            1 => 'มกราคม', 2 => 'กุมภาพันธ์', 3 => 'มีนาคม', 4 => 'เมษายน',
            5 => 'พฤษภาคม', 6 => 'มิถุนายน', 7 => 'กรกฎาคม', 8 => 'สิงหาคม',
            9 => 'กันยายน', 10 => 'ตุลาคม', 11 => 'พฤศจิกายน', 12 => 'ธันวาคม',
        ];

        return $date->day.' '.$months[$date->month].' '.($date->year + 543);
    }
}
