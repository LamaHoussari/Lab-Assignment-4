@extends('layouts.app')

@section('content')

<h2>{{ $recipe->name }}</h2>

<p><strong>Description:</strong></p>
<p>{{ $recipe->description }}</p>

<p><strong>Ingredients:</strong></p>
<p>{{ $recipe->ingredients }}</p>

<p><strong>Instructions:</strong></p>
<p>{{ $recipe->instructions }}</p>

<a href="{{ route('recipes.index') }}" class="btn btn-secondary">
    Back
</a>

@endsection