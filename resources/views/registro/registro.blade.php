@if(session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>
    @vite('resources/css/registro.css')
</head>
<body>
    <div class="container">
    <form action="{{ route('clientes.store') }}" method="POST"> @csrf
         <label for="nome">Nome:</label> <input type="text" name="nome" required>

         <br><br> <label for="email">Email:</label> 
         <input type="email" name="email" required><br><br>

         <label for="password">Password:</label> 
         <input type="password" name="password" required><br><br> 

         <label for="morada">Morada:</label> 
         <input type="text" name="morada"><br><br> 

         <label for="nif">NIF:</label> 
         <input type="text" name="nif" maxlength="9"><br><br>

         <a href="{{ url('/') }}">Cancelar</a><br><br>
         <button type="submit">Registar</button> 
    
    </form>
  </div>

</body>
</html>