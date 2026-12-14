
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account | TASKED</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="auth-page">

<div class="auth-card">
    <a href="/" class="brand">TASKED<span>.</span></a>

    <h1>Create your account</h1>
    <p class="muted">Get organised. One task at a time.</p>

    @if ($errors->any())
        <div class="alert">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <label for="name">Full name</label>
        <input id="name" type="text" name="name"
               value="{{ old('name') }}" required maxlength="255">

        <label for="email">Email address</label>
        <input id="email" type="email" name="email"
               value="{{ old('email') }}" required>

        <label for="password">Password</label>
        <input id="password" type="password" name="password"
               required minlength="8">

        <label for="password_confirmation">Confirm password</label>
        <input id="password_confirmation" type="password"
               name="password_confirmation" required minlength="8">

        <button type="submit" class="btn btn-primary">
            Create account
        </button>
    </form>

    <p class="auth-footer">
        Already have an account?
        <a href="{{ route('login') }}">Sign in</a>
    </p>
</div>

</body>
</html>
