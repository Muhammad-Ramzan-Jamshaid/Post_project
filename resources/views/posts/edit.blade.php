@extends('includes.main')
@section('content')
    {!! $title !!}

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form class="mt-5 p-5" action="{{ route('update.student', $record->id) }}" method="post">
        @csrf
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Name</label>
            <input type="text" name="name" class="form-control"  aria-describedby="emailHelp" value="{{ $record->name }}">
        </div>

        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Email</label>
            <input type="email" name="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp"  value="{{ $record->email }}">
        </div>

        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Age</label>
            <input type="number" name="age" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp"  value="{{ $record->age }}">
        </div>

        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Gender</label>
            <select name="gender" id="" class="form-control">
                <option> Select Gender </option>
                <option value="male" {{ $record->gender == 'male' ? 'selected' : '' }}>Male</option>
                <option value="female" {{ $record->gender == 'female' ? 'selected' : '' }}>Female</option>
                <option value="other" {{ $record->gender == 'other' ? 'selected' : '' }}> Other </option>
            </select>
        </div>


        <div class="mb-3">
            <label for="exampleInputPassword1" class="form-label">Address</label>
            <input type="text" name="address" class="form-control"  value="{{ $record->address }}">
        </div>

        <div class="mb-3">
            <label for="exampleInputPassword1" class="form-label">Phone Number</label>
            <input type="number" name="phone" class="form-control" id="exampleInputPassword1"  value="{{ $record->phone }}">
        </div>

        <button type="submit" class="btn btn-primary" >Update Student</button>
    </form>
@endsection
