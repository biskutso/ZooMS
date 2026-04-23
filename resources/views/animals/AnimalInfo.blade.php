@extends('animals.index')

@section('containerClass', 'container-small')

@section('content')
    <h2>Animal Details</h2>

    <div class="details-box">
        <p><strong>ID:</strong> {{ $animal->id }}</p>
        <p><strong>Name:</strong> {{ $animal->name }}</p>
        <p><strong>Species:</strong> {{ $animal->species }}</p>
        <p><strong>Age:</strong> {{ $animal->age }}</p>
        <p><strong>Habitat:</strong> {{ $animal->habitat }}</p>
    </div>

    <div class="button-group">
        <a href="{{ route('home') }}" class="btn">Back to List</a>
        <a href="{{ route('animals.edit', $animal->id) }}" class="btn btn-edit">Edit</a>
    </div>
@endsection