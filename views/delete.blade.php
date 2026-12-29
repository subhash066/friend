@extends('layout')

@section('title', 'Delete Course')

@section('content')

<h2>Delete Course</h2>

@if($error)
    <p class="error">
        {{ $error }}
    </p>
@endif

<p>
    Are you sure you want to delete
    <strong>{{ $record['CourseName'] }}</strong>?
</p>

<form method="post" action="delete.php?id={{ $record['CourseID'] }}">

    <button type="submit">Yes, delete</button>

    <a href="index.php">Cancel</a>

</form>

@endsection
