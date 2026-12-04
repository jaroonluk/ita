<?php

namespace App\Http\Controllers;

use App\Models\SurveySC;
use App\Models\tblapplication;
use Illuminate\Http\Request;

class Survey2controller extends Controller
{
    public function show($years,$id_apps,$username)
    {
        // ดึงข้อมูลจากฐานข้อมูลด้วย id
        //$survey = SurveySC::find($id);

                  // ใช้ค่าจาก URL ในการ Query
            $survey = SurveySC::where('years', $years)
            ->where('id_apps', $id_apps) // ใช้เงื่อนไขจาก URL
            ->where('username', $username) // ใช้เงื่อนไขจาก URL
            ->first();  

            $apps = tblapplication::find($id_apps);
            $app_url=$apps->URL;

        // ตรวจสอบว่ามีข้อมูลหรือไม่
        if (!$survey) { // ไม่มีข้อมูล
           // dd($id_apps);
             // ปิดหน้าต่างนี้ กลับไปยังหน้าใช้งานระบบต่อไป            
             return redirect()->away($app_url);
            //  return redirect()->back()->with('error', 'Survey not found');
        }else{
            $status1 = $survey->status1;
            $id = $survey->id;
         //  dd($status1);
            if($status1 === 0) //เคยใช้งานระบบ แต่ยังไม่ประเมิน
            {
                //dd($status1);
                //return view('survey.show', compact('id_apps'));
                //$currentYear = Date("Y");
                // Insert ไว้ได้เลย ไปถึงหน้า view ค่อย update
                // $apps1=SurveySC::create([
                //     'years' => $currentYear,
                //     'id_apps' => $id_apps,
                //     'username' => $username,
                //     'status1' => $status1,                    
                // ]);
                // $lastInsertedId = $apps1->id;
                //return view('demo',compact('currentYear','id_apps','username','status1'));
                //return view('demo',['id' => $lastInsertedId]);
                return view('demo',compact('id','app_url'));
               // return view('demo', compact('id_apps'));
                
            }else{  // เคยใช้งานระบบและประเมินแล้ว
                // ปิดหน้าต่างนี้ กลับไปยังหน้าใช้งานระบบต่อไป
                //dd($app_url);
                return redirect()->away($app_url);
                //dd($status1);
            }
        }

        // ส่งข้อมูลไปยัง View
        return view('survey.show', compact('survey'));
    }

    public function edit(SurveySC $surveySC)
{
    // Fetch the survey record by ID
    $surveySC = SurveySC::find($id);

    // Check if the record exists
    if (!$surveySC) {
        return redirect()->route('survey.index')->with('error', 'Survey not found.');
    }

    // Pass the model to the view
    return view('survey.edit', compact('surveySC'));
}

public function update(Request $request,$id)
{

         $data = $request->validate([
            'rating' => 'required|int',
            'comment' => 'required|string|max:255',
            'status1' => 'required|int',
            'typepeple' => 'required|int',
        ]);

        dd($data);

        SurveySC::find($id)->update($data);
        $surveySC->update($data);
        dd($data['url']);
        return redirect($data['url']);
}

}
