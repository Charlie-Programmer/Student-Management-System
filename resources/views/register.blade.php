<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register</title>

<link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

<main class="card">

    <h1>REGISTER</h1>

    <form id="registerForm" action="/register" method="POST">
        @csrf

        @if(session('success'))
            <p class="success">
                {{ session('success') }}
            </p>
        @endif

        <label class="field">
            <span>Name</span>
            <input type="text" name="name" autocomplete="name" placeholder=" " required value="{{ old('name') }}">
        </label>

        <label class="field">
            <span>Email</span>
            <input type="email" name="email" autocomplete="email" placeholder=" " required value="{{ old('email') }}">
        </label>

        <label class="field">
            <span>Password</span>
            <input type="password" name="password" autocomplete="new-password" placeholder=" " required>
        </label>

        <label class="field">
            <span>Confirm Password</span>
            <input type="password" name="password_confirmation" autocomplete="new-password" placeholder=" " required>
        </label>

        @if($errors->any())
            <ul class="error">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <button type="submit">Register</button>
    </form>

    <p class="switch">
        Already Registered?
        <a href="{{ route('login') }}">Log In</a>
    </p>

</main>

<script src="{{ asset('script.js') }}"></script>

</body>
</html>