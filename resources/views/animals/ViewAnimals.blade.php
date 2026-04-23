@extends('animals.index')

@section('containerClass', 'container-wide')

@section('content')
    <h2>Animal List</h2>

    @if(session('success'))
        <div class="message">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('home') }}?page=add" class="btn">+ Add New Animal</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Species</th>
            <th>Age</th>
            <th>Habitat</th>
            <th>Action</th>
        </tr>

        @foreach($animals as $animal)
        <tr>
            <td>{{ $animal->id }}</td>
            <td>{{ $animal->name }}</td>
            <td>{{ $animal->species }}</td>
            <td>{{ $animal->age }}</td>
            <td>{{ $animal->habitat }}</td>
            <td>
                <a href="{{ route('animals.show', $animal->id) }}" class="btn">View</a>
                <a href="{{ route('animals.edit', $animal->id) }}" class="btn btn-edit">Edit</a>

                <form action="{{ route('animals.destroy', $animal->id) }}" method="POST" class="inline-form" onsubmit="return confirm('Are you sure you want to delete this animal?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-delete">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
@endsection