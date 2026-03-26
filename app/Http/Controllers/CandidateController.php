<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Candidate;
class CandidateController extends Controller
{
    public function index()
{
    $candidates = Candidate::all();
    return view('index', compact('candidates'));
}

    public function store(Request $request)
{
    Candidate::create([
    'firstname' => $request->firstname,
    'middlename' => $request->middlename,
    'lastname' => $request->lastname,
    'gender' => $request->gender,
    'address' => $request->address,
    'position' => $request->position,
    'party' => $request->party
]);
    return redirect('/candidates');
}
public function edit($id)
{
    $candidate = Candidate::findOrFail($id);
    return view('edit', compact('candidate'));
}

public function update(Request $request, $id)
{
    $candidate = Candidate::findOrFail($id);

    $candidate->update($request->all());

    return redirect('/candidates');
}
}




