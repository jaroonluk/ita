<?php

namespace App\Http\Controllers;

use App\Models\SurveySC;
use Illuminate\Http\Request;
//use Carbon\Carbon;

class SurveySCController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // select table surveyscs where years / id_apps / user return status1 
        // if ไม่มีข้อมูล ให้กลับไปหน้าทำงานระบบ ปิดหน้าประเมินไป
        // else มีข้อมูล if(status1 = 0) ให้ไปหน้าประเมินก่อน else (status1=1) ให้กลับไปหน้าทำงานระบบ ปิดหน้าประเมินไป
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $currentYear = Date("Y");
        return view('demo',compact('currentYear'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //------------------ p-A ----------------------->
        //$currentYear = Date("Y");
      
        $data=$request->all();
        // return redirect()->route('demo.create')->with('success', 'Thank you for your feedback!');
        //return redirect()->back()->with('success', 'Rating submitted successfully!');
        //------------------ p-A ----------------------->

        // $currentYear = Carbon::now()->year;

        // $validated = $request->validate([
        //     'years' => $currentYear,
        //     'rating' => 'required|integer|min:1|max:10',
        //     'comment' => 'nullable|string',
        //     'id_apps' => 'nullable|integer',
        //     'username' => 'nullable|string',
        //     'status1' => 'nullable|integer',
        // ]);

      //dd($validated);
      // Survey::create($validated);
      //--------------- update ------------------>
      // ถ้า status === 0 คือ insert ====
      SurveySC::create($data);
      return redirect()->route('demo.create')->with('success', 'Thank you for your feedback!');
      // ถ้า status === 1 คือ update =====

      //------------- insert ------------------->
      
      //----------- end insert ----------------->
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\SurveySC  $surveySC
     * @return \Illuminate\Http\Response
     */
    // public function show(SurveySC $surveySC)
    // {
    //     //
    // }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\SurveySC  $surveySC
     * @return \Illuminate\Http\Response
     */
    public function edit(SurveySC $surveySC)
    {
        return view('demo', compact('surveySC'));

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\SurveySC  $surveySC
     * @return \Illuminate\Http\Response
     */
   public function update(Request $request, SurveySC $surveySC)
   //public function update(Request $request, $id)
    {
        $surveySC->update($request->all());
         // ตรวจสอบข้อมูลที่ส่งมา
        //  $data = $request->validate([
        //     'rating' => 'required|int',
        //     'comment' => 'required|string|max:255',
        //     'status1' => 'required|int',
        //     'typepeple' => 'required|int',
        // ]);

     // ค้นหาข้อมูลที่ต้องการอัปเดต
     //$survey = SurveySC::findOrFail($id);

     // อัปเดตข้อมูล
    // $surveySC->update($data);

        // Redirect พร้อมข้อความแจ้งเตือน
        dd($data['url']);
        return redirect($data['url']);
       // return redirect()->route('survey.edit', $id)->with('success', 'Survey updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\SurveySC  $surveySC
     * @return \Illuminate\Http\Response
     */
    public function destroy(SurveySC $surveySC)
    {
        //
    }

    //--------------------------- getData --------------------->

    public function show($id)
    {
        // ดึงข้อมูลจากฐานข้อมูลด้วย id
        $survey = Survey::find($id);

        // ตรวจสอบว่ามีข้อมูลหรือไม่
        if (!$survey) {
            return redirect()->back()->with('error', 'Survey not found');
        }

        // ส่งข้อมูลไปยัง View
        return view('survey.show', compact('survey'));
    }

    //---------------------------end getData --------------------->
}
