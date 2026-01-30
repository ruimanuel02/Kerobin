<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    @vite('resources/css/login.css')
</head>
<body>
     <div class="login-container">
        <h2>Login</h2>
    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <form action="/login" method="POST">
        @csrf
        <label>Email:</label>
        <input type="email" name="email" required><br><br>

        <label>Password:</label>
        <input type="password" name="password" required><br><br>

         <a href="{{ url('/registro') }}">Criar conta</a><br><br>

        <button type="submit">Entrar</button>
    </form>
</div>
</body>
</html>
