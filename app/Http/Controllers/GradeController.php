<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    public function index()
    {
        return Grade::all();
    }

    public function show($id)
    {
        return Grade::find($id);
    }

    public function store(Request $request)
    {
        $grade = Grade::create($request->all());

        return response()->json([
            'message' => 'Grade berhasil ditambahkan',
            'data' => $grade
        ]);
    }

    public function update(Request $request, $id)
    {
        $grade = Grade::find($id);

        $grade->update($request->all());

        return response()->json([
            'message' => 'Grade berhasil diupdate'
        ]);
    }

    public function destroy($id)
    {
        Grade::destroy($id);

        return response()->json([
            'message' => 'Grade berhasil dihapus'
        ]);
    }

    // HALAMAN WEB
    public function gradesPage()
    {
        $grades = Grade::all();

        return view('grades', compact('grades'));
    }
}