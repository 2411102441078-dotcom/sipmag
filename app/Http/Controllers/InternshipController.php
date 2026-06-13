<?php

namespace App\Http\Controllers;

use App\Models\Internship;
use Illuminate\Http\Request;

class InternshipController extends Controller
{
    // HALAMAN WEB
    public function internshipsPage()
    {
        $internships = Internship::all();

        return view('internships', compact('internships'));
    }

    // API - TAMPILKAN SEMUA DATA
    public function index()
    {
        return Internship::all();
    }

    // API - TAMPILKAN SATU DATA
    public function show($id)
    {
        return Internship::find($id);
    }

    // API - TAMBAH DATA
    public function store(Request $request)
    {
        $internship = Internship::create($request->all());

        return response()->json([
            'message' => 'Data berhasil ditambahkan',
            'data' => $internship
        ]);
    }

    // API - UPDATE DATA
    public function update(Request $request, $id)
    {
        $internship = Internship::find($id);

        if (!$internship) {
            return response()->json([
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        $internship->update($request->all());

        return response()->json([
            'message' => 'Data berhasil diupdate'
        ]);
    }

    // API - HAPUS DATA
    public function destroy($id)
    {
        Internship::destroy($id);

        return response()->json([
            'message' => 'Data berhasil dihapus'
        ]);
    }
}