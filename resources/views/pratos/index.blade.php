@extends('layouts.app')

@section('content')
<h2>Lista de Pratos</h2>

 <button type="submit"><a href="{{ route('pratos.create') }}">Novo Prato</a></button>
<table>
    <tr>
        <th>Nome</th>
        <th>Preço</th>
        <th>Calorias</th>
        <th>Ações</th>
    </tr>
    @foreach($pratos as $prato)
    <tr>
        <td>{{ $prato->nome }}</td>
        <td>{{ $prato->preco }}</td>
        <td>{{ $prato->calorias }}</td>
       <td class="actions">
    <a href="{{ route('pratos.edit', $prato->id) }}">
        <i class="fa-solid fa-pen-to-square"></i>
    </a>
    <form action="{{ route('pratos.destroy', $prato->id) }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit" style="background:none;border:none;color:red;cursor:pointer;">
            <i class="fa-solid fa-trash"></i>
        </button>
    </form>
</td>

    </tr>
    @endforeach
</table>
@endsection
