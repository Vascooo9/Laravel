<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use RealRashid\SweetAlert\Facades\Alert;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = "Data Student";
        $students = Student::get(); //select * from users

        return view('student.index', compact('title', 'students'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = "Create New User";
        return view('student.create', compact('title'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([ 
            'name' => 'required|string|',
            'email' => 'required|email|unique:students,email',
            'gender' => 'nullable',
            'phone' => 'nullable',
            'address' => 'nullable',
            'iamge' => 'nullable|image|mines:jpg, png,jpeg|max:2048'
        ]);

        $imageName = null;
        if($request->hasFile('imagae')){
            $imageName = time(). '.'.$request->image->extension();
            $request->image->move(public_path('uploads/students'), $imageName);
        }

        //insert into users () values()
        Student::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'gender' => $request->gender,
            'address' => $request->address,
            'image' => $imageName,
        ]);

        Alert::success('Sukses nambahin data', 'Berhasil Blay');
        return redirect()->route('student.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $title = "Edit User";
        $student = Student::find($id); //select * from users where $id=id
        return view('student.edit', compact('title', 'role'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            
            'name' => 'required|string|',
            'email' => 'required|email|unique:students,email,' .$id,
            'gender' => 'nullable',
            'phone' => 'nullable',
            'address' => 'nullable',
            'iamge' => 'nullable|image|mines:jpg, png,jpeg|max:2048'
            
        ]);

        $student = Student::find($id);
        $imageName = $student->image;
        if($request->hasFile('image')){
            if ($student->image){
                unlink(public_path('uploads/students/' . $student->imgae));
            }
            //gambar baru
            $imageName = time(). '.' .$request->image->extension();
            $request->image->move(public_path('uploads/students'), $imageName);
        }

        $student->name = $request->name;
        $student->email = $request->email;
        $student->gender = $request->gender;
        $student->address = $request->address;
        $student->phone = $request->phone;
        $student->image = $request->image;
    
        $student->save();

        Alert::success('Success Title', 'Berhasil Blay');
        return redirect()->route('student.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $student = Student::find($id);
        $student->delete();
        unlink(public_path('uploads/students/' . $student->image));

         Alert::success('Success Title', 'Done ga blay? done');
        return redirect()->route('student.index');
    }
}
