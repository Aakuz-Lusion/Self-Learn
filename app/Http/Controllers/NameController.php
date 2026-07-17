<?php
namespace App\Http\Controllers;

use App\Models\Name;
use Illuminate\Http\Request;

class NameController extends Controller
{
    // 1. Show the welcome page with all names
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
}
