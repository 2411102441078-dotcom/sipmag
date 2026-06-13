<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function index()
    {
        return Application::all();
    }

    public function show($id)
    {
        return Application::find($id);
    }

    public function store(Request $request)
    {
        $application = Application::create($request->all());

        return response()->json([
            'message' => 'Application berhasil ditambahkan',
            'data' => $application
        ]);
    }

    public function update(Request $request, $id)
    {
        $application = Application::find($id);

        $application->update($request->all());

        return response()->json([
            'message' => 'Application berhasil diupdate'
        ]);
    }

    public function destroy($id)
    {
        Application::destroy($id);

        return response()->json([
            'message' => 'Application berhasil dihapus'
        ]);
    }

    public function applicationsPage()
    {
        $applications = Application::all();

        return view('applications', compact('applications'));
    }
}