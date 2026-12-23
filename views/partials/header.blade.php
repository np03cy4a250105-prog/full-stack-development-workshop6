<header>
    <div class="logo">StudyHub</div>
    <nav>
        <a href="index.php#home">Home</a>
        <a href="index.php#courses">Courses</a>
        <a href="add.php">Add Resource</a>
        <a href="index.php#resources">Resources</a>
        <a href="index.php#tutorials">Tutorials</a>
        <a href="index.php#about">About</a>

        @if(!empty($_SESSION['user_id']))
            <a href="logout.php">Logout ({{ $_SESSION['username'] }})</a>
        @else
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        @endif
    </nav>
</header>