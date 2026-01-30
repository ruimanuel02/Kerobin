@extends('layouts.app')

@section('content')
<h2>Editar Prato</h2>

<form action="{{ route('pratos.update', $prato->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div>
        <label for="nome">Nome:</label>
        <input type="text" name="nome" id="nome" value="{{ old('nome', $prato->nome) }}" required>
    </div>

    <div>
        <label for="preco">Preço:</label>
        <input type="number" step="0.01" name="preco" id="preco" value="{{ old('preco', $prato->preco) }}" required>
    </div>

    <div>
        <label for="calorias">Calorias:</label>
        <input type="number" name="calorias" id="calorias" value="{{ old('calorias', $prato->calorias) }}" required>
    </div>

    <div>
        <label for="descricao">Descrição:</label>
        <textarea name="descricao" id="descricao" rows="4">{{ old('descricao', $prato->descricao) }}</textarea>
    </div>

    <div>
        <label for="alimento_id">Categoria:</label>
        <select name="alimento_id" id="alimento_id" required>
            <option value="">-- Selecione uma categoria --</option>
            @foreach($alimentos as $alimento)
                <option value="{{ $alimento->id }}" 
                    {{ old('alimento_id', $prato->alimento_id) == $alimento->id ? 'selected' : '' }}>
                    {{ ucfirst($alimento->tipo) }}
                </option>
            @endforeach
        </select>
    </div>

    <button type="submit">Atualizar</button>
</form>
@endsection
