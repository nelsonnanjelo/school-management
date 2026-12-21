<?php
namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;
use App\Models\Mark;
use App\Models\Exam;
use App\Models\Student;
use App\Models\Subject;
use App\Models\SchoolClass;
use Illuminate\Http\Request;

class MarkController extends Controller
{
    /**
     * Display the marks entry form.
     */
    public function entryForm(Request $request)
    {
        $exams = Exam::all();
        $classes = SchoolClass::all();
        $subjects = Subject::orderBy('name')->get();

        $students = collect();
        $selectedExam = null;
        $selectedSubject = null;

        if (
            $request->filled('exam_id') &&
            $request->filled('class_id') &&
            $request->filled('subject_id')
        ) {
            $selectedExam = Exam::findOrFail($request->exam_id);
            $selectedSubject = Subject::findOrFail($request->subject_id);

            $students = Student::with([
                'user',
                'marks' => function ($query) use ($request) {
                    $query->where('exam_id', $request->exam_id)
                        ->where('subject_id', $request->subject_id);
                }
            ])
                ->where('class_id', $request->class_id)
                ->where('status', 'active')
                ->get();
        }

        return view('exams.marks-entry', compact(
            'exams',
            'classes',
            'subjects',
            'students',
            'selectedExam',
            'selectedSubject'
        ));
    }


    /**
     * Save student marks.
     */
    public function store(Request $request)
    {
        $request->validate([
            'exam_id'    => 'required|exists:exams,id',
            'subject_id' => 'required|exists:subjects,id',
            'marks'      => 'required|array',
        ]);

        $subject = Subject::findOrFail($request->subject_id);

        foreach ($request->marks as $studentId => $marksObtained) {

            if ($marksObtained === null || $marksObtained === '') {
                continue;
            }

            $grade = $this->calculateGrade(
                $marksObtained,
                $subject->full_marks
            );

            Mark::updateOrCreate(
                [
                    'student_id' => $studentId,
                    'exam_id'    => $request->exam_id,
                    'subject_id' => $request->subject_id,
                ],
                [
                    'marks_obtained' => $marksObtained,
                    'full_marks'     => $subject->full_marks,
                    'grade'          => $grade,
                    'remarks'        => $request->remarks[$studentId] ?? null,
                ]
            );
        }

        return redirect()->back()->with(
            'success',
            'Marks saved successfully!'
        );
    }


    /**
     * Calculate a student's grade.
     */
    private function calculateGrade($marks, $fullMarks)
    {
        if ($fullMarks <= 0) {
            return '-';
        }

        $percentage = ($marks / $fullMarks) * 100;

        if ($percentage >= 80) return 'A';
        if ($percentage >= 70) return 'B';
        if ($percentage >= 60) return 'C';
        if ($percentage >= 50) return 'D';
        if ($percentage >= 33) return 'E';

        return 'F';
    }


    /**
     * Display an individual student's report card.
     */
    public function reportCard(Student $student, Exam $exam)
    {
        $student->load('user', 'class', 'section');

        $marks = Mark::with('subject')
            ->where('student_id', $student->id)
            ->where('exam_id', $exam->id)
            ->get();

        $totalObtained = $marks->sum('marks_obtained');
        $totalFull = $marks->sum('full_marks');

        $percentage = $totalFull > 0
            ? round(($totalObtained / $totalFull) * 100, 2)
            : 0;

        $grade = $totalFull > 0
            ? $this->calculateGrade($totalObtained, $totalFull)
            : '-';

        return view('exams.report-card', compact(
            'student',
            'exam',
            'marks',
            'totalObtained',
            'totalFull',
            'percentage',
            'grade'
        ));
    }


    /**
     * Display report cards for all students in a selected class.
     */
    public function classReports(Request $request)
    {
        // Examination and class dropdowns.
        $exams = Exam::with('academicYear')->get();

        $classes = SchoolClass::all();

        // IMPORTANT: Retrieve ALL subjects, not just subjects with marks.
        $subjects = Subject::orderBy('name')->get();

        // Initialize variables.
        $students = collect();
        $exam = null;
        $selectedClass = null;

        if (
            $request->filled('exam_id') &&
            $request->filled('class_id')
        ) {
            $validated = $request->validate([
                'exam_id' => 'required|exists:exams,id',
                'class_id' => 'required|exists:classes,id',
            ]);

            // Selected examination.
            $exam = Exam::with('academicYear')
                ->findOrFail($validated['exam_id']);

            // Selected class.
            $selectedClass = SchoolClass::findOrFail(
                $validated['class_id']
            );

            // Retrieve all students in the selected class.
            // Load their marks for the selected examination.
            $students = Student::with([
                'user',
                'class',
                'section',
                'marks' => function ($query) use ($exam) {
                    $query->where('exam_id', $exam->id)
                        ->with('subject');
                }
            ])
                ->where('class_id', $selectedClass->id)
                ->orderBy('admission_number')
                ->get();

            // Calculate totals, percentages and grades.
            foreach ($students as $student) {

                $totalObtained = $student->marks->sum('marks_obtained');

                $totalFull = $student->marks->sum('full_marks');

                $percentage = $totalFull > 0
                    ? round(($totalObtained / $totalFull) * 100, 2)
                    : 0;

                $overallGrade = $totalFull > 0
                    ? $this->calculateGrade(
                        $totalObtained,
                        $totalFull
                    )
                    : '-';

                $student->setAttribute(
                    'total_obtained',
                    $totalObtained
                );

                $student->setAttribute(
                    'total_full',
                    $totalFull
                );

                $student->setAttribute(
                    'percentage',
                    $percentage
                );

                $student->setAttribute(
                    'overall_grade',
                    $overallGrade
                );
            }

            // Arrange students from highest to lowest total marks.
            $students = $students
                ->sortByDesc('total_obtained')
                ->values();

            // Assign positions. Equal totals receive equal positions.
            $rank = 0;
            $previousTotal = null;

            foreach ($students as $index => $student) {

                if (
                    $previousTotal === null ||
                    $student->total_obtained != $previousTotal
                ) {
                    $rank = $index + 1;
                }

                $student->setAttribute('rank', $rank);

                $previousTotal = $student->total_obtained;
            }
        }

        return view('exams.report-card', compact(
            'exams',
            'classes',
            'students',
            'subjects',
            'exam',
            'selectedClass'
        ));
    }
}
