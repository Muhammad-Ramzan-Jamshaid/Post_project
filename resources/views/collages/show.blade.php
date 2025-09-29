@extends('includes.main')
@section('content')

    {!! $title !!}

    <h3> Collage Name </h3>

    <p>{{ $record->name }}</p>

    <h3> Collage Address </h3>

    <p>{{ $record->address }}</p>


    <h3> Collage Email </h3>

    <p>{{ $record->email }}</p>
@endsection
