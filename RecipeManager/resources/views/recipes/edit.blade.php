@extends('layouts.app')

@section('content')

<h2>Edit Recipe</h2>

<form action="{{ route('recipes.update', $recipe->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" value="{{ $recipe->name }}">
    </div>

    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control">{{ $recipe->description }}</textarea>
    </div>

    <div class="mb-3">
        <label>Ingredients</label>
        <textarea name="ingredients" class="form-control">{{ $recipe->ingredients }}</textarea>
    </div>

    <div class="mb-3">
        <label>Instructions</label>
        <textarea name="instructions" class="form-control">{{ $recipe->instructions }}</textarea>
    </div>

    <button type="submit" class="btn btn-primary">Update</button>
</form>

@endsection