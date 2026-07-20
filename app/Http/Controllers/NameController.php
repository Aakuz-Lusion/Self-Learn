<?php
namespace App\Http\Controllers;

use App\Models\Name;
use Illuminate\Http\Request;

class NameController extends Controller
{
    public function index()
    {
        $allNames = Name::all();

        return view('welcome', ['names' => $allNames]);
    } 

    public function store(Request $request)
    {
        Name::create([
            'name' => $request->input('name'),
        ]);

        
        return redirect('/')->with('success', 'Name saved!');
    }

    public function destroy($id)
    {
        $name = Name::findOrfail($id);
        $name->delete();
        return redirect('/')->with('success', 'Name deleted!');
    }
    public function edit($id)
    {
        $name = Name::findOrfail($id);
        return view('edit', ['name' => $name]);
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);
        $name = Name::findOrfail($id);
        $name->update([
            'name' => $request->input('name'),
        ]);
        return redirect('/')->with('success', 'Name updated!');
    }
}
