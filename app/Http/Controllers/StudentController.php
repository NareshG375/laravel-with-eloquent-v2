<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\StudentRequest;
use Illuminate\Database\QueryException;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $students =   Student::orderBy('id','desc')->paginate(10);
        return view('index',compact('students'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StudentRequest $request)
    {
        try{

            Student::create([
                "name"=>$request->name,
                "email"=>$request->email,
                "age"=>$request->age,
                "city"=>$request->city
            ]);

        return redirect()->route('students.index')->with('success','Student Has been created Successfully');

        } catch(QueryException $e){

              Log::error('Database Error: '.$e->getMessage());
                return redirect()->back()
                         ->withInput() // keeps the old input
                         ->with('error', 'Something went wrong while saving the student. Please try again.');
        }
    }
 
      

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {   
        //$student  = Student::findOrFail($id); 
       return view('show',compact('student'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        //$student  = Student::findOrFail($id);
        return view('edit',compact('student'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StudentRequest $request, string $id)
    {
        try{
            $student  = Student::findorFail($id);
            $student->update($request->only(['name','age','city']));

            return redirect()->route('students.index')
                 ->with('success', 'Student Details Updated Successfully');
        }catch(QueryException $e)
        {
            Log::error('Database Error while updating student', ['error' => $e->getMessage()]);
            return redirect()->back()->withInput()->with('error','Something went wrong while updating the student. Please try again.');
        }
       

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try{
            $student  = Student::findOrFail($id);
            $student->delete();
            return redirect()->route('students.index')
                         ->with('success', 'Student deleted successfully.');

        }catch(ModelNotFoundException  $e)
        {
             return redirect()->route('students.index')
                         ->with('error', 'Student not found.');
        }
        catch (QueryException $e) {
            Log::error('Database Error while deleting student', ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Something went wrong while deleting the student.');
        }
       


    }
}
