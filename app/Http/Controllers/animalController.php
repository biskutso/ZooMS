<?php

namespace App\Http\Controllers;

use App\Models\Animals;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class animalController extends Controller
{
    public function index(){
        $animals = Animals::all();

        if (request('page') == 'add') {
            return view('animals.AddAnimal');
        }

        return view('animals.ViewAnimals', compact('animals'));
    }

    public function store(Request $request){
        $animal = Animals::create([
            'name'=>$request->name,
            'species'=>$request->species,
            'age'=>$request->age,
            'habitat'=>$request->habitat
        ]);

        return redirect()->route('home')->with('success', 'Animal added successfully.');
    }

    public function show($id){
	    $animal = Animals::findOrFail($id);
	    return view('animals.AnimalInfo', compact('animal'));
    }

    public function edit($id){
	    $animal = Animals::findOrFail($id);
	    return view('animals.EditAnimal', compact('animal'));
    }

    public function update(Request $request, $id){
	    $animal = Animals::findOrFail($id);
	    $animal->update([
            'name'=>$request->name,
            'species'=>$request->species,
            'age'=>$request->age,
            'habitat'=>$request->habitat
        ]);

        return redirect()->route('home')->with('success', 'Animal updated successfully.');

    }

    public function destroy($id){
	    $animal = Animals::findOrFail($id);
	    $animal->delete();

	    return redirect()->route('home')->with('success', 'Animal deleted successfully.');
    }
}
