<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::orderBy('created_at', 'desc')->paginate(10);
        return view('students.list', compact('students'));
    }

    public function edit($id)
    {
        $student = Student::findOrFail($id);
        return view('students.edit', compact('student'));
    }

    public function profile($id)
    {
        $student = Student::findOrFail($id);
        return view('students.profile', compact('student'));
    }

    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20|unique:students,phone,' . $id,
            'email' => 'nullable|email|max:255',
            'passport' => 'nullable|string|max:50',
            'dob' => 'nullable|date',
            'country' => 'nullable|string|max:100',
            'other_country' => 'nullable|string|max:100',
            'intake_year' => 'nullable|string|max:4',
            'intake_month' => 'nullable|string|max:20',
            'desired_university' => 'nullable|string|max:255',
            'desired_course' => 'nullable|string|max:255',
            'married_status' => 'nullable|string|max:20',
            'lead_source' => 'nullable|string|max:50',
            'referral_by' => 'nullable|string|max:255',
            'agency_name' => 'nullable|string|max:255',
            'other_lead_source' => 'nullable|string|max:255',
            'last_qualification' => 'nullable|string|max:100',
            'other_qualification' => 'nullable|string|max:255',
            'bachelor_type' => 'nullable|string|max:20',
            'target_qualification' => 'nullable|string|max:255',
            'english_test' => 'nullable|string|max:50',
            'english_score' => 'nullable|string|max:50',
            'other_english_test' => 'nullable|string|max:100',
            'score' => 'nullable|string|max:50',
            'passed_year' => 'nullable|integer|min:1990|max:2030',
            'file' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->except(['file', '_token']);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('students'), $filename);
            $data['photo'] = 'students/' . $filename;
        }

        $student->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Student updated successfully!'
        ]);
    }

    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        $student->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Student deleted successfully!'
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $student = Student::findOrFail($id);
        $student->update(['status' => $request->status]);
        
        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully!'
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20|unique:students,phone',
            'email' => 'nullable|email|max:255',
            'passport' => 'nullable|string|max:50',
            'dob' => 'nullable|date',
            'country' => 'nullable|string|max:100',
            'other_country' => 'nullable|string|max:100',
            'intake_year' => 'nullable|string|max:4',
            'intake_month' => 'nullable|string|max:20',
            'desired_university' => 'nullable|string|max:255',
            'desired_course' => 'nullable|string|max:255',
            'married_status' => 'nullable|string|max:20',
            'lead_source' => 'nullable|string|max:50',
            'referral_by' => 'nullable|string|max:255',
            'agency_name' => 'nullable|string|max:255',
            'other_lead_source' => 'nullable|string|max:255',
            'last_qualification' => 'nullable|string|max:100',
            'other_qualification' => 'nullable|string|max:255',
            'bachelor_type' => 'nullable|string|max:20',
            'target_qualification' => 'nullable|string|max:255',
            'english_test' => 'nullable|string|max:50',
            'english_score' => 'nullable|string|max:50',
            'other_english_test' => 'nullable|string|max:100',
            'score' => 'nullable|string|max:50',
            'passed_year' => 'nullable|integer|min:1990|max:2030',
            'file' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->except(['file', '_token']);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('students'), $filename);
            $data['photo'] = 'students/' . $filename;
        }

        $student = Student::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Student added successfully!',
            'student' => $student
        ]);
    }
}