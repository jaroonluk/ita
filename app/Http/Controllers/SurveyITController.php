<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SurveyIT;
use App\Models\tblapplication;

class SurveyITController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

       return view('surveyit.show2');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('surveyit.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    // public function store(Request $request)
    public function store($years,$id_apps,$username)
    {
        $apps = tblapplication::find($id_apps);
        $app_url=$apps->URL;
        $nameapps=$apps->nameapps;



        $usernames1 = base64_decode($username);
        $usernames = substr($usernames1, 0, -5);

        //-------------------- chect แต่ละปีให้ประเมิน 1 ครั้ง -------------------------

        $survey = SurveyIT::where('years', $years)
            ->where('id_apps', $id_apps) // ใช้เงื่อนไขจาก URL
            ->where('username', $usernames) // ใช้เงื่อนไขจาก URL
            ->first();

        if (!$survey) { // ไม่มีข้อมูล ยังไม่เข้าใช้งาน
            $survey=new SurveyIT([
                'years' => $years,
                'id_apps' => $id_apps,
                'username' => $usernames,
                'status1' => "0",
            ]);
            $survey->save();
            $lastInsertedId = $survey->id;
            return view('surveyIT.create', [
                'id_apps' => $id_apps,
                'lastInsertedId' => $lastInsertedId,
                'nameapps' => $nameapps,
                'notice' => 'first',
            ]);
        }else{ // ถ้ามีข้อมูล
            $status1 = $survey->status1;
            $id = $survey->id;
            if($status1 == 0) //เคยใช้งานระบบ แต่ยังไม่ประเมิน
            {
                return view('surveyIT.show', [
                    'survey' => $survey,
                    'nameapps' => $nameapps,
                    'notice' => 'return',
                    'lastUsed' => $this->thaiDate($survey->created_at),
                ]);
            }elseif($status1 == 1){ // เคยใช้งาน และประเมินแล้ว
                //กลับไปยังหน้าใช้งานระบบ
                return redirect()->away($app_url);
            }
        }
        //--------------------------------------------



    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\SurveyIT  $surveyIT
     * @return \Illuminate\Http\Response
     */
    // public function show(SurveyIT $surveyIT)
    public function show($years,$id_apps,$username)
    {
        $usernames1 = base64_decode($username);
        $usernames = substr($usernames1, 0, -5);
       // dd($usernames);
        // ใช้ค่าจาก URL ในการ Query
        $survey = SurveyIT::where('years', $years)
        ->where('id_apps', $id_apps) // ใช้เงื่อนไขจาก URL
        ->where('username', $usernames) // ใช้เงื่อนไขจาก URL
            ->orderBy('id', 'desc') // จัดลำดับจากมากไปน้อย
        ->first();

        //dd($survey->toArray());


        $apps = tblapplication::find($id_apps);
        $app_url=$apps->URL;
        $nameapps=$apps->nameapps;

       // dd($app_url);
         // ตรวจสอบว่ามีข้อมูลหรือไม่
         if (!$survey) { // ไม่มีข้อมูล
              // ปิดหน้าต่างนี้ กลับไปยังหน้าใช้งานระบบต่อไป
              return redirect()->away($app_url);
         }else{
             $status1 = $survey->status1;
             $id = $survey->id;
             if($status1 == 0) //เคยใช้งานระบบ แต่ยังไม่ประเมิน
             {
                return view('surveyIT.show', [
                    'survey' => $survey,
                    'nameapps' => $nameapps,
                    'notice' => 'return',
                    'lastUsed' => $this->thaiDate($survey->created_at),
                ]);
             }else{  // เคยใช้งานระบบและประเมินแล้ว
                 // ปิดหน้าต่างนี้ กลับไปยังหน้าใช้งานระบบต่อไป
                 //dd($app_url);
                 return redirect()->away($app_url);
                 //dd($status1);
             }
         }

        return view('surveyit.show', compact('survey'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\SurveyIT  $surveyIT
     * @return \Illuminate\Http\Response
     */
    // public function edit(SurveyIT $surveyIT)
    public function edit($id)
    {
    // ดึงข้อมูลตามพารามิเตอร์ที่ได้รับ (หากต้องการ)
    $data = [
        'years' => $years,
        'id_apps' => $id_apps,
        'username' => $username,
    ];
   // dd($data);
   return view('surveyit.create', compact('years', 'id_apps', 'username'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\SurveyIT  $surveyIT
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $survey = SurveyIT::find($id);
        $survey->rating =  $request->get('rating')?? 10;
        $survey->rating1 =  $request->get('rating1')?? 5;
        $survey->rating2 =  $request->get('rating2')?? 5;
        $survey->rating3 =  $request->get('rating3')?? 5;
        $survey->rating4 =  $request->get('rating4')?? 5;
        $survey->comment =  $request->get('comment');
        $survey->status1 = 1;
        $survey->typepeple =  $request->get('typepeple');
        $survey->departmentid =  $request->get('departmentid');
        $survey->save();

        $apps = tblapplication::find($request->get('id_apps'));
        $app_url=$apps->URL;
        return redirect()->away($app_url);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\SurveyIT  $surveyIT
     * @return \Illuminate\Http\Response
     */
    public function destroy(SurveyIT $surveyIT)
    {
        //
    }

    private function thaiDate($value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        $date = \Illuminate\Support\Carbon::parse($value)->timezone('Asia/Bangkok');
        $months = [
            1 => 'มกราคม', 2 => 'กุมภาพันธ์', 3 => 'มีนาคม', 4 => 'เมษายน',
            5 => 'พฤษภาคม', 6 => 'มิถุนายน', 7 => 'กรกฎาคม', 8 => 'สิงหาคม',
            9 => 'กันยายน', 10 => 'ตุลาคม', 11 => 'พฤศจิกายน', 12 => 'ธันวาคม',
        ];

        return $date->day.' '.$months[$date->month].' '.($date->year + 543);
    }
}
