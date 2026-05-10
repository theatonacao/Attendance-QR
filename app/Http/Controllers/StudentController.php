<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use SimpleSoftwareIO\QrCode\Facades\QrCode; // For QR code generation
use Illuminate\Support\Facades\File; // For file handling (deleting old QR codes)


class StudentController extends Controller
{
    private function generateQrCode(Student $student): string
    {
        $fileName =
            $student->grade . '_' .
            $student->section . '_' .
            $student->last_name .
            strtoupper(substr($student->first_name, 0, 1));

        $fileName = str_replace(' ', '_', $fileName);

        $qrName = $fileName . '.svg';
        $qrPath = public_path('qrcodes/' . $qrName);

        if (!File::exists(public_path('qrcodes'))) {
            File::makeDirectory(public_path('qrcodes'), 0755, true);
        }

        file_put_contents(
            $qrPath,
            QrCode::format('svg')
                ->size(500)
                ->margin(4)
                ->errorCorrection('H')
                ->generate((string) $student->lrn)
        );

        return 'qrcodes/' . $qrName;
    }

    public function index()
    {
        $students = Student::latest()->get();

        return view('students.index', compact('students'));
    }

    
    public function create()
    {
        return view('students.create');
    }

// Store a newly created student in the database and generate a QR code
    public function store(Request $request)
    {
    $student = Student::create($request->all());

    $student->update([
        'qr_code' => $this->generateQrCode($student)
    ]);

    return redirect()->route('students.index');
    }

// Show the form for editing the specified student
    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

 // Update the student record and regenerate the QR code if necessary
    public function update(Request $request, Student $student)
    {
        $student->update($request->all());

        $student->update([
            'qr_code' => $this->generateQrCode($student)
        ]);

        return redirect()->route('students.index');
    }

// Delete the student record and the associated QR code file
    public function destroy(Student $student)
    {
        if ($student->qr_code) {

        $qrPath = public_path($student->qr_code);

        if (File::exists($qrPath)) {
            File::delete($qrPath);
        }
    }

    $student->delete();

    return redirect()->route('students.index');
    }
}
