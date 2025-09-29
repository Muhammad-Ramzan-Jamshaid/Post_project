@extends('includes.main')
@section('content')
    {!! $title !!}
    <a href="{{ route('collages.create') }}" class="btn btn-outline-success"> Create Collage</a>
    <table class="table mt-5">
        <thead>
        <tr>
            <th scope="col">id</th>
            <th scope="col">Name</th>
            <th scope="col">Email</th>
            <th scope="col">Age</th>

            <th scope="col">Action</th>
        </tr>
        </thead>
        <tbody>
        @foreach($records as $student)
        <tr>
            <th scope="row">{{ $student->id }}</th>
            <td>{{ $student->name }}</td>
            <td>{{ $student->address }}</td>
            <td>{{ $student->email }}</td>
            <td>
                <a href="{{ route('collages.view', $student->id) }}" class="btn btn-outline-warning"> View </a>
                <a href="{{ route('collages.edit', $student->id) }}" class="btn btn-outline-success"> Edit </a>
                <a href="{{ route('collages.delete', $student->id) }}" class="btn btn-outline-danger"> Delete </a>
            </td>
        </tr>
        @endforeach

        </tbody>
    </table>   {{ $records->links() }}

@endsection

