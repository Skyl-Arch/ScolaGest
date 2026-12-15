<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Contracts\View\View;

class StudentController extends Controller
{
    public function index(): View
    {
        $students = Student::orderBy('nom')->orderBy('prenom')->get();

        return view('students.index', ['students' => $students]);
    }
}
