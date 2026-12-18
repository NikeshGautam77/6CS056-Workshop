
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

    <x-navbar />

    <h1>Login</h1>

    <form action="/login" method="POST">

        @csrf

        <div>
            <label>Email:</label>
            <input type="email" name="email" value="{{ old('email') }}">
            @error('email')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label>Password:</label>
            <input type="password" name="password">
            @error('password')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">Login</button>

    </form>

    <p>Don't have an account? 
        <a href="/register">Register here</a>
    </p>

</body>
</html>
