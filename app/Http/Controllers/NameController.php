<?php
namespace App\Http\Controllers;

use App\Models\Name;
use Illuminate\Http\Request;

class NameController extends Controller
{
    public function index()
    {
        $names = Name::all();
        return view('welcome', compact('names'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        // Create a new record
        Name::create([
            'name' => $request->name,
        ]);

        return redirect()->route('welcome')->with('success', 'Name saved successfully!');
    }
}
