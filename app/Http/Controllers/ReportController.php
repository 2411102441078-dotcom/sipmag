<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        return Report::all();
    }

    public function show($id)
    {
        return Report::find($id);
    }

    public function store(Request $request)
    {
        $report = Report::create($request->all());

        return response()->json([
            'message' => 'Report berhasil ditambahkan',
            'data' => $report
        ]);
    }

    public function update(Request $request, $id)
    {
        $report = Report::find($id);

        $report->update($request->all());

        return response()->json([
            'message' => 'Report berhasil diupdate'
        ]);
    }

    public function destroy($id)
    {
        Report::destroy($id);

        return response()->json([
            'message' => 'Report berhasil dihapus'
        ]);
    }

    public function reportsPage()
    {
        $reports = Report::all();

        return view('reports', compact('reports'));
    }
}