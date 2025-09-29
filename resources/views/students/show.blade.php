@extends('includes.main')
@section('content')

    {!! $title !!}

    <h3> Student Name </h3>

    <p>{{ $record->name }}</p>

    <h3> Student Email </h3>

    <p>{{ $record->email }}</p>


    <h3> Student Age </h3>

    <p>{{ $record->age }}</p>
@endsection
