
@extends('layout')

@section('title', 'Login - Learner Hub')

@section('content')

<section>

    <h2>Login to Your Account</h2>

    <!-- Display Login Error -->

    @if($error)

        <p class="error">{{ $error }}</p>

    @endif

    <!-- Login Form -->

    <form method="post" action="login.php">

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

        <button type="submit">Login</button>

    </form>

    <p>
        Don't have an account?
        <a href="register.php">Register Here</a>
    </p>

</section>

@endsection
