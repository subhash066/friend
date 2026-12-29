
@extends('layout')

@section('title', 'Add Course')

@section('content')

<h2>Add New Course</h2>

<!-- Display Validation Errors -->

@if($errors)

    <ul class="errors">

        @foreach($errors as $error)

            <li>{{ $error }}</li>

        @endforeach

    </ul>

@endif

<!-- Add Course Form -->

<form method="post" action="add.php" enctype="multipart/form-data">

    <label for="title">Course Title</label>

    <input
        type="text"
        id="title"
        name="title"
        value="{{ $title }}"
    >

    <label for="description">Description</label>

    <textarea
        id="description"
        name="description"
    >{{ $description }}</textarea>

    <label for="file">
        Image (JPG, PNG or WEBP, maximum 2 MB)
    </label>

    <input
        type="file"
        id="file"
        name="file"
        accept="image/jpeg,image/png,image/webp"
    >

    <label for="alt">Image Alt Text</label>

    <input
        type="text"
        id="alt"
        name="alt"
        value="{{ $alt }}"
    >

    <label for="levelID">Course Level</label>

    <select id="levelID" name="levelID">

        <option value="">Select Level</option>

        @foreach($levels as $level)

            <option
                value="{{ $level['LevelID'] }}"
                {{ (string)$levelID === (string)$level['LevelID'] ? 'selected' : '' }}
            >
                {{ $level['LevelName'] }}
            </option>

        @endforeach

    </select>

    <label for="duration">Duration (Weeks)</label>

    <input
        type="number"
        id="duration"
        name="duration"
        value="{{ $duration }}"
    >

    <button type="submit">Add Course</button>

</form>

@endsection
