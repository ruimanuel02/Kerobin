<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Lista de Clientes</title>
</head>
<body>
    <h2>Lista de Clientes</h2>

    <table border="1" cellpadding="5">
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Email</th>
            <th>Morada</th>
            <th>NIF</th>
        </tr>
        @foreach($clientes as $cliente)
            <tr>
                <td>{{ $cliente->id }}</td>
                <td>{{ $cliente->nome }}</td>
                <td>{{ $cliente->email }}</td>
                <td>{{ $cliente->morada }}</td>
                <td>{{ $cliente->nif }}</td>
            </tr>
        @endforeach
    </table>

    <br>
    <a href="/registro">Voltar ao Registro</a>
</body>
</html>
