
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In | TASKED</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="auth-page">

<div class="auth-card">
    <a href="/" class="brand">TASKED<span>.</span></a>

    <h1>Welcome back</h1>
    <p class="muted">Sign in to manage your tasks.</p>

    @if ($errors->any())
        <div class="alert">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <label for="email">Email address</label>
        <input id="email" type="email" name="email"
               value="{{ old('email') }}" required>

        <label for="password">Password</label>
        <input id="password" type="password" name="password" required>

        <button type="submit" class="btn btn-primary">
            Sign in
        </button>
    </form>

    <p class="auth-footer">
        Don't have an account?
        <a href="{{ route('register') }}">Create one</a>
    </p>
</div>

</body>
</html>
