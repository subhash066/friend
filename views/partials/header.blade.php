<header>
    <h1>Learner Hub</h1>
    <p>Your Gateway for knowledge and success</p>
</header>

<nav>
    <a href="index.php">Home</a>
    <a href="index.php#courses">Courses</a>
    <a href="index.php#resources">Resources</a>
    <a href="index.php#contact">Contact</a>

    @if($username)
        <span>Welcome, {{ $username }}</span>
        <a href="logout.php">Logout</a>
    @else
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
    @endif
</nav>