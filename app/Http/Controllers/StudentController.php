<?php

namespace App\Http\Controllers;
use App\Models\Student;
use App\Models\Jurusan;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::all();
        return view('students.index', compact('students'));
    }

    public function create()
    {
        $jurusans = Jurusan::all();
        return view('students.create', compact('jurusans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nisn' => 'required|unique:students',
            'umur' => 'required|integer',
            'alamat' => 'required',
            'jurusan' => 'required'
        ]);

        Student::create($request->all());

        return redirect()->route('students.index')
                         ->with('success', 'Data siswa berhasil ditambahkan');
    }

    public function show($id)
    {
        $student = Student::findOrFail($id);
        return view('students.show', compact('student'));
    }

    public function edit($id)
    {
        $student = Student::findOrFail($id);
        $jurusans = Jurusan::all();
        return view('students.edit', compact('student', 'jurusans'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'nisn' => 'required',
            'umur' => 'required|integer',
            'alamat' => 'required',
            'jurusan' => 'required'
        ]);

        $student = Student::findOrFail($id);
        $student->update($request->all());

        return redirect()->route('students.index')
                         ->with('success', 'Data siswa berhasil diupdate');
    }

    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        $student->delete();

        return redirect()->route('students.index')
                         ->with('success', 'Data siswa berhasil dihapus');
    }
}
