<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    // =========================
    // WEB CRUD
    // =========================

    public function companiesPage()
    {
        $companies = Company::all();
        return view('companies', compact('companies'));
    }

    public function createPage()
    {
        return view('company_create');
    }

    public function storeWeb(Request $request)
    {
        Company::create([
            'name' => $request->name,
            'address' => $request->address,
            'email' => $request->email,
            'phone' => $request->phone,
        ]);

        return redirect('/companies');
    }

    public function editPage($id)
    {
        $company = Company::findOrFail($id);
        return view('company_edit', compact('company'));
    }

    public function updateWeb(Request $request, $id)
    {
        $company = Company::findOrFail($id);

        $company->update([
            'name' => $request->name,
            'address' => $request->address,
            'email' => $request->email,
            'phone' => $request->phone,
        ]);

        return redirect('/companies');
    }

    public function deleteWeb($id)
    {
        Company::destroy($id);

        return redirect('/companies');
    }

    // =========================
    // API CRUD
    // =========================

    public function index()
    {
        return Company::all();
    }

    public function show($id)
    {
        return Company::find($id);
    }

    public function store(Request $request)
    {
        $company = Company::create($request->all());

        return response()->json([
            'message' => 'Company berhasil ditambahkan',
            'data' => $company
        ]);
    }

    public function update(Request $request, $id)
    {
        $company = Company::find($id);

        $company->update($request->all());

        return response()->json([
            'message' => 'Company berhasil diupdate'
        ]);
    }

    public function destroy($id)
    {
        Company::destroy($id);

        return response()->json([
            'message' => 'Company berhasil dihapus'
        ]);
    }
}