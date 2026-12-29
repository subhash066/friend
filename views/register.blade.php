
@extends('layout')

@section('title', 'Register - Learner Hub')

@section('content')

<section>

    <h2>Create New Account</h2>

    <!-- Display Registration Error -->

    @if($error)

        <p class="error">{{ $error }}</p>

    @endif

    <!-- Registration Form -->

    <form method="post" action="register.php">

        <label for="username">Username</label>

        <input
            type="text"
            id="username"
            name="username"
            placeholder="Username"
            value="{{ $username }}"
            required
        >

        <label for="password">Password</label>

        <input
            type="password"
            id="password"
            name="password"
            placeholder="Password"
            required
        >

        <button type="submit">Register</button>

    </form>

    <p>
        Already have an account?
        <a href="login.php">Login Here</a>
    </p>

</section>

@endsection
