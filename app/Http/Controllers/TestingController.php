<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TestingController extends Controller
{
    // Show Create Form
    public function index()
    {
        return view('index');
    }

    // Store Data
    public function store(Request $request)
    {
        return redirect()->route('testing.index');
    }   

    // Show User
    public function create()
    {
        return view('create');
    }

    // Show User
    public function show($id)
    {
       return view('delete');
    }

    // Edit Form
    public function edit($id)
    {
        return view('edit');
    }

    // Update Data
    public function update(Request $request, $id)
    {
       return "Updated Successfully";
    }

    // Delete Confirmation Form
    public function delete($id)
    {
       return view('delete');
    }

    // Destroy Data
    public function destroy($id)
    {
        return "Deleted Successfully";
    }
}