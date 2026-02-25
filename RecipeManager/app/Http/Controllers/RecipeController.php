<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Http\Request;

class RecipeController extends Controller
{
    
    public function index()
    {
        $recipes = Recipe::all();
        return view('recipes.index', compact('recipes'));
    }

public function show(Recipe $recipe)
{
    return view('recipes.show', compact('recipe'));
}
    public function create()
    {
        return view('recipes.create');
    }

  
    public function store(Request $request)
    {
        Recipe::create($request->all());
        return redirect()->route('recipes.index');
    }

   
    public function edit(Recipe $recipe)
    {
        return view('recipes.edit', compact('recipe'));
    }
    public function update(Request $request, Recipe $recipe)
    {
        $recipe->update($request->all());
        return redirect()->route('recipes.index');
    }


    public function destroy(Recipe $recipe)
    {
        $recipe->delete();
        return redirect()->route('recipes.index');
    }
}
