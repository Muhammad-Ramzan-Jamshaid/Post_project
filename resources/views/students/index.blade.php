@extends('includes.main')
@section('content')
    {!! $title !!}
    <a href="{{ route('student.create') }}" class="btn btn-outline-success"> Create Student</a>
    <table class="table mt-5">
        <thead>
        <tr>
            <th scope="col">id</th>
            <th scope="col">Name</th>
            <th scope="col">Email</th>
            <th scope="col">Age</th>
            <th scope="col">Gender</th>
            <th scope="col">Address</th>
            <th scope="col">Phone Number</th>
            <th scope="col">Action</th>
        </tr>
        </thead>
        <tbody>
        @foreach($records as $student)
        <tr>
            <th scope="row">{{ $student->id }}</th>
            <td>{{ $student->name }}</td>
            <td>{{ $student->email }}</td>
            <td>{{ $student->age }}</td>
            <td>{{ $student->gender }}</td>
            <td>{{ $student->address }}</td>
            <td>{{ $student->phone }}</td>
            <td>
                <a href="{{ route('student.view', $student->id) }}" class="btn btn-outline-warning"> View </a>
                <a href="{{ route('student.edit', $student->id) }}" class="btn btn-outline-success"> Edit </a>
                <a href="{{ route('student.delete', $student->id) }}" class="btn btn-outline-danger"> Delete </a>
            </td>
        </tr>
        @endforeach

        </tbody>
    </table>   {{ $records->links() }}

@endsection

