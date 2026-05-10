<?php

//hello jbmacs


namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Student;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function scanner()
    {
        return view('attendance.scanner');
    }

    public function scan(Request $request)
    {
        $student = Student::where('lrn', $request->qr_code)->first();

        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => 'Student not found'
            ]);
        }

        Attendance::create([
            'student_id' => $student->id,
            'lrn' => $student->lrn,
            'date' => now()->toDateString(),
            'time' => now()->format('H:i:s'),
            'scan_type' => $request->scan_type,
            'remarks' => $request->remarks
        ]);

        return response()->json([
            'success' => true,
            'student' => $student,
            'time' => now()->format('h:i A')
        ]);
    }

     public function report()
    {
        $attendances = Attendance::with('student')
            ->latest()
            ->get();

        return view('attendance.report', compact('attendances'));
    }
}