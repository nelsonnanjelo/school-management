<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\User;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\AcademicYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;


class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::with('user', 'class', 'section');

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        if ($request->filled('section_id')) {
            $query->where('section_id', $request->section_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->whereHas('user', function ($userQuery) use ($search) {
                    $userQuery->where('name', 'like', "%{$search}%");
                })
                ->orWhere('roll_number', 'like', "%{$search}%")
                ->orWhere('admission_number', 'like', "%{$search}%");
            });
        }

        $students = $query->latest()->paginate(15);
        $classes = SchoolClass::all();
        $sections = Section::all();

        return view('students.index', compact('students', 'classes', 'sections'));
    }

    public function create()
    {
        $classes = SchoolClass::all();
        $sections = Section::all();
        $academicYears = AcademicYear::all();

        return view('students.create', compact('classes', 'sections', 'academicYears'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'               => 'required|string|max:255',
            'phone'              => 'nullable|string|max:20',
            'date_of_birth'      => 'required|date',
            'gender'             => 'required|in:male,female,other',
            'blood_group'        => 'nullable|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'address'            => 'nullable|string',
            'class_id'           => 'required|exists:classes,id',
            'section_id'         => 'required|exists:sections,id',
            'academic_year_id'   => 'required|exists:academic_years,id',
            'admission_date'     => 'required|date',
            'previous_school'    => 'nullable|string|max:255',
            'medical_conditions' => 'nullable|string|max:255',
            'photo'              => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Handle photo upload
        $photoName = null;

        if ($request->hasFile('photo')) {
            $photoName = time() . '.' . $request->photo->extension();

            $request->photo->storeAs('photos', $photoName, 'public');
        }

        // Create student user record (no student email)
        $user = User::create([
            'name'          => $request->name,
            'password'      => Hash::make('password123'),
            'phone'         => $request->phone,
            'date_of_birth' => $request->date_of_birth,
            'gender'        => $request->gender,
            'blood_group'   => $request->blood_group,
            'address'       => $request->address,
            'photo'         => $photoName,
            'status'        => 'active',
        ]);

        $user->assignRole('student');

        // Generate admission and roll numbers
        $studentNumber = Student::count() + 1;

        $admissionNumber = 'ADM-' . date('Y') . '-' .
            str_pad($studentNumber, 4, '0', STR_PAD_LEFT);

        $rollNumber = $request->class_id .
            $request->section_id .
            str_pad($studentNumber, 3, '0', STR_PAD_LEFT);

        // Create student record
        Student::create([
            'user_id'            => $user->id,
            'roll_number'        => $rollNumber,
            'admission_number'   => $admissionNumber,
            'admission_date'     => $request->admission_date,
            'class_id'           => $request->class_id,
            'section_id'         => $request->section_id,
            'academic_year_id'   => $request->academic_year_id,
            'previous_school'    => $request->previous_school,
            'medical_conditions' => $request->medical_conditions,
            'status'             => 'active',
        ]);

        // Notify administrators
        \App\Models\SystemNotification::notifyAdmins(
            'New Student Registered',
            $request->name . ' has been registered in the system',
            route('dashboard.students.index'),
            'fas fa-user-graduate',
            '#2563eb'
        );

        $message = 'Student registered successfully!';

        // JSON response for AJAX
        if ($request->expectsJson()) {
            return response()->json([
                'success'  => true,
                'message'  => $message,
                'redirect' => route('dashboard.students.index'),
            ]);
        }

        return redirect()
            ->route('dashboard.students.index')
            ->with('success', $message);
    }

    public function show(Student $student)
    {
        $student->load(
            'user',
            'class',
            'section',
            'academicYear',
            'attendances',
            'marks.subject',
            'fees'
        );

        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        $student->load('user');

        $classes = SchoolClass::all();
        $sections = Section::all();
        $academicYears = AcademicYear::all();

        return view('students.edit', compact(
            'student',
            'classes',
            'sections',
            'academicYears'
        ));
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name'               => 'required|string|max:255',
            'phone'              => 'nullable|string|max:20',
            'date_of_birth'      => 'nullable|date',
            'gender'             => 'nullable|in:male,female,other',
            'blood_group'        => 'nullable|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'address'            => 'nullable|string',
            'class_id'           => 'required|exists:classes,id',
            'section_id'         => 'required|exists:sections,id',
            'academic_year_id'   => 'nullable|exists:academic_years,id',
            'status'             => 'required|in:active,inactive,transferred,graduated',
            'previous_school'    => 'nullable|string|max:255',
            'medical_conditions' => 'nullable|string|max:255',
            'photo'              => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Update photo when a new one is uploaded
        if ($request->hasFile('photo')) {

            if ($student->user->photo) {
                Storage::disk('public')->delete(
                    'photos/' . $student->user->photo
                );
            }

            $photoName = time() . '.' . $request->photo->extension();

            $request->photo->storeAs('photos', $photoName, 'public');

            $student->user->update([
                'photo' => $photoName,
            ]);
        }

        // Update personal information
        // Students do not have email addresses
        $student->user->update([
            'name'          => $request->name,
            'phone'         => $request->phone,
            'date_of_birth' => $request->date_of_birth,
            'gender'        => $request->gender,
            'blood_group'   => $request->blood_group,
            'address'       => $request->address,
        ]);

        // Update academic information
        $student->update([
            'class_id'           => $request->class_id,
            'section_id'         => $request->section_id,
            'academic_year_id'   => $request->academic_year_id,
            'previous_school'    => $request->previous_school,
            'medical_conditions' => $request->medical_conditions,
            'status'             => $request->status,
        ]);

        $message = 'Student updated successfully!';

        // JSON response for AJAX
        if ($request->expectsJson()) {
            return response()->json([
                'success'  => true,
                'message'  => $message,
                'redirect' => route('dashboard.students.index'),
            ]);
        }

        return redirect()
            ->route('dashboard.students.index')
            ->with('success', $message);
    }

    public function destroy(Student $student)
    {
        if ($student->user->photo) {
            Storage::disk('public')->delete(
                'photos/' . $student->user->photo
            );
        }

        $student->user->delete();

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Student deleted successfully!',
            ]);
        }

        return redirect()
            ->route('dashboard.students.index')
            ->with('success', 'Student deleted successfully!');
    }

    public function idCard(Student $student)
    {
        $student->load('user', 'class', 'section');

        return view('students.id-card', compact('student'));
    }

    public function promoteForm(Student $student)
    {
        $classes = SchoolClass::all();
        $sections = Section::all();

        return view('students.promote', compact(
            'student',
            'classes',
            'sections'
        ));
    }

    public function promote(Request $request, Student $student)
    {
        $request->validate([
            'to_class_id'   => 'required|exists:classes,id',
            'to_section_id' => 'required|exists:sections,id',
        ]);

        StudentPromotion::create([
            'student_id'       => $student->id,
            'from_class_id'    => $student->class_id,
            'to_class_id'      => $request->to_class_id,
            'from_section_id'  => $student->section_id,
            'to_section_id'    => $request->to_section_id,
            'academic_year_id' => $student->academic_year_id,
            'promoted_by'      => auth()->id(),
            'promoted_at'      => now(),
        ]);

        $student->update([
            'class_id'   => $request->to_class_id,
            'section_id' => $request->to_section_id,
        ]);

        return redirect()
            ->route('dashboard.students.index')
            ->with('success', 'Student promoted successfully!');
    }
}
