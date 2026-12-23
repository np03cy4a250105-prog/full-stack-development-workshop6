@extends('layout')

@section('title', 'Register - StudyHub')

@section('content')
<main style="max-width: 600px; margin: 40px auto; padding: 20px;">
    <h2>Register</h2>

    @if($error)
        <p style="color: red; background: #ffe6e6; padding: 10px; border-radius: 5px;">
            {{ $error }}
        </p>
    @endif

    <form method="post" style="display: flex; flex-direction: column; gap: 15px;">
        <div>
            <label for="username">Username</label><br>
            <input type="text" id="username" name="username" placeholder="Username" style="width: 100%; padding: 8px;" required>
        </div>
        <div>
            <label for="password">Password</label><br>
            <input type="password" id="password" name="password" placeholder="Password" style="width: 100%; padding: 8px;" required>
        </div>
        <button type="submit" class="button" style="cursor: pointer;">Register</button>
        <a href="login.php" style="text-align: center;">Already have an account? Login</a>
    </form>
</main>
@endsection