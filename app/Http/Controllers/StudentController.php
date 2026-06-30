<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    //

    public function show(Request $req)
    { 
        //validate
        $req->validate([
    'username'=>'required|min:3',
    'email' => 'required|email'
                       ]);

                       //insert data throgh model
                       $student = new Student();

                       //extract data
        $student->name = $req->input('username');
        $student->email = $req->input('email');
        $student->age = $req->input('age');
        $student->save();
        //show data through view
        return view('profile',['username'=>$student->name,'email'=>$student->email]);
    }

    public function display()
    {
        $students = Student::all();
        return view('display',compact('students'));
    }
    // display single student
    public function details(Student $student)
    {
          
        //   $student=Student::findOrFail($id);
          return view('details',compact('student'));

    }
    //edit studetn detail
    public function edit_form(Student $student)
{
   return view('edit_form',compact('student'));
}
public function make_change(Student $student,Request $req)
{
   $student->name = $req->input('username');
   $student->age = $req->input('age');
   $student->save();

return redirect("/display/$student->id")
->with('message','Edited Successfully!');
}

public function destroy(Student $student)
{
   $student->delete();
   return redirect('/display')->with('message','Record deleted!');
}
}
?>