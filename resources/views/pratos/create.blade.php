@extends('layouts.app')

@section('content')
<h2>Novo Prato</h2>

<form action="{{ route('pratos.store') }}" method="POST">
    @csrf

    <div>
        <label for="nome">Nome:</label>
        <input type="text" name="nome" id="nome" value="{{ old('nome') }}" required>
    </div>

    <div>
        <label for="preco">Preço:</label>
        <input type="number" step="0.01" name="preco" id="preco" value="{{ old('preco') }}" required>
    </div>

    <div>
        <label for="calorias">Calorias:</label>
        <input type="number" name="calorias" id="calorias" value="{{ old('calorias') }}" required>
    </div>

    <div>
        <label for="descricao">Descrição:</label>
        <textarea name="descricao" id="descricao" rows="4">{{ old('descricao') }}</textarea>
    </div>

    <div>
        <label for="alimento_id">Categoria:</label>
        <select name="alimento_id" id="alimento_id" required>
            <option value="">-- Selecione uma categoria --</option>
            @foreach($alimentos as $alimento)
                <option value="{{ $alimento->id }}" {{ old('alimento_id') == $alimento->id ? 'selected' : '' }}>
                    {{ ucfirst($alimento->tipo) }}
                </option>
            @endforeach
        </select>
    </div>

    <button type="submit">Guardar</button>
</form>
@endsection
