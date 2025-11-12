<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Teacher;

use App\Models\Student;

use App\Models\Book;

class NestedController extends Controller
{
    public function index()
    {
        $teachers = Teacher::with('students.books')->get();

        return view('nested.index',compact('teachers'));
    }

    public function create()
    {
        $teachers = Teacher::all();

        $students = Student::all();

        $books = Book::all();

        return view('nested.create',compact('teachers','students','books'));
    }

    public function store(Request $request)
    {
        if ($request->teacher_id)
        {
            $teacher = Teacher::find($request->teacher_id);
        } 
        
        elseif ($request->teacher_name)
        {
            $teacher = Teacher::create(['name' => $request->teacher_name]);
        }  

        else
        {
            return back()->with('error','Please enter or select name');
        }

        // Student
        if ($request->student_id)
        {
            $student = Student::find($request->student_id);
        } 
        
        elseif ($request->student_name)
        {
            $student = Student::create([
                'name' => $request->student_name,
                'teacher_id' => $teacher->id,
            ]);
        }  

        else
        {
            return back()->with('error','Please enter or select name');
        }

        // book
        if ($request->book_id)
        {
            $book = Book::find($request->book_id);
        } 
        
        elseif ($request->book_name)
        {
            $book = Book::create([
                'name' => $request->book_name,
                'student_id' => $student->id,
            ]);
        }  

        else
        {
            return back()->with('error','Please enter or select name');
        }

        return redirect()->back()->with('success','Data added successfully.');

    }



}
