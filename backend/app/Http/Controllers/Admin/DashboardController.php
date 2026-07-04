<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\ClassSection;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\StudentEnrollment;
use App\Models\ClassSubject;
use App\Models\TeacherSubject;
use App\Models\ExamTimetable;
use App\Models\ExamType;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'teachers' => Teacher::count(),
            'students' => Student::count(),
            'subjects' => Subject::count(),
            'academicYears' => AcademicYear::count(),
            'classes' => SchoolClass::count(),
            'sections' => Section::count(),
            'teacherSubjects' => TeacherSubject::count(),
            'classSections' => ClassSection::count(),
            'classSubjects' => ClassSubject::count(),
            'enrollments' => StudentEnrollment::count(),
            'examTimetables' => ExamTimetable::count(),
            'examTypes' => ExamType::count(),
        ]);
    }
}