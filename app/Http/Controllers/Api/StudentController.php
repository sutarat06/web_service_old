<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //ดึงข้อมูล student ทั้มั้งหมดและส่งกลับเป็น JSON response
       $model = Student::query()
        ->limit (20)
        ->get();
       
        return response()->json([
        'message' => 'Student API ',
        'name' => 'SUTARAT',
        'data' => $model,
    ]);

    } 

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $student = Student::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'group_id' => $request->group_id,
        ]);

        return response()->json([
            'data' => $student,
            'student' => 'Created',
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         //อัพเดทข้อมูล student โดยใช้ id ที่ได้รับมา
        // dd($id);
        $model = Student::where('id', $id)->update([
            'first_name' => $request->fitst_name,
            'last_name' => $request->last_name,
            'group_id' => $request->group_id,
        ]);

        return response()->json([
            'data' => $model,
            'student' => 'Updated',

        ]);
       
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // dd($id);
        $model = Student::destroy($id);

        return response()->json([
            'data' => $model,
            'student' => 'Deleted',

        ]);
    }
}
