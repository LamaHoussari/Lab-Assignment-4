@extends('layouts.app')

@section('content')

<h2>Add New Recipe</h2>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('recipes.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" value="{{ old('name') }}">
    </div>

    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control">{{ old('description') }}</textarea>
    </div>

    <div class="mb-3">
        <label>Ingredients</label>
        <textarea name="ingredients" class="form-control">{{ old('ingredients') }}</textarea>
    </div>

    <div class="mb-3">
        <label>Instructions</label>
        <textarea name="instructions" class="form-control">{{ old('instructions') }}</textarea>
    </div>

    <button type="submit" class="btn btn-success">Save</button>
</form>

@endsection