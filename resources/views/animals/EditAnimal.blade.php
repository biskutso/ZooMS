@extends('animals.index')

@section('content')
    <h2>Edit Animal</h2>

    <form action="{{ route('animals.update', $animal->id) }}" method="POST">
        @csrf

        <label>Name:</label>
        <input type="text" name="name" value="{{ $animal->name }}" required>

        <label>Species:</label>
        <input type="text" name="species" value="{{ $animal->species }}" required>

        <label>Age:</label>
        <input type="number" name="age" value="{{ $animal->age }}" required>

        <label>Habitat:</label>
        <input type="text" name="habitat" value="{{ $animal->habitat }}" required>

        <div class="button-group">
            <button type="submit" class="btn">Update Animal</button>
            <a href="{{ route('home') }}" class="btn">Back to List</a>
        </div>
    </form>
@endsection