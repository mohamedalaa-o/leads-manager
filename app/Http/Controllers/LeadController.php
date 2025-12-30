<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lead;


class LeadController extends Controller
{

public function index() {
    $leads = Lead::latest()->get();
    return view('leads.index', compact('leads'));
}

public function create() {
    return view('leads.form');
}

public function store(Request $request) {
    $data = $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:leads',
        'phone' => 'nullable',
        'status' => 'required'
    ]);

    Lead::create($data);
    return redirect()->route('home')->with('success', 'Lead Added');
}

public function edit(Lead $lead) {
    return view('leads.form', compact('lead'));
}

public function update(Request $request, Lead $lead) {
    $data = $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:leads,email,' . $lead->id,
        'phone' => 'nullable',
        'status' => 'required'
    ]);

    $lead->update($data);
    return redirect()->route('home')->with('success', 'Lead Updated');
}

public function destroy(Lead $lead) {
    $lead->delete();
    return back()->with('success', 'Lead Deleted');
}

}
