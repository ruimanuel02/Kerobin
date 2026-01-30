@if(session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        nav {
            background: #333;
            padding: 10px;
        }
        nav a {
            color: #fff;
            margin-right: 15px;
            text-decoration: none;
            font-weight: bold;
        }
        nav a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <h1>WELCOME</h1>

    <!-- Menu de navegação -->
    <nav>
        <a href="{{ route('pratos.index') }}">Pratos</a>
        <a href="{{ route('pratos.menu') }}">Menu</a>
    </nav>

    <p>Escolhe uma opção no menu acima para começar.</p>
</body>
</html>
