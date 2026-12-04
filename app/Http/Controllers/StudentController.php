<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
  
    public function viewStudents(){

        $student = Student::all();

        return response()->json([
            'status' => 'success',
            'message' => 'get_all_students',
            'data' => $student,
        ]);
    }

     public function createStudent(Request $request){

        $student = Student::create($request->all());

        return response()->json([
            'status' => 'success',
            'message' => 'student_created',
            'data' => $student,
        ]);
}
}
