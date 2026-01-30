@extends('layouts.app')

@section('content')
<h2>Menu de Pratos</h2>

<link rel="stylesheet" href="{{ asset('css/menu.css') }}">

<div class="menu-container">
    @foreach($menu as $categoria => $pratos)
        <div class="menu-coluna">
            <h3>{{ ucfirst($categoria) }}</h3>
            <ul>
                @foreach($pratos as $prato)
                    <li class="menu-item">
                        <strong>{{ $prato->nome }}</strong><br>
                        <span class="preco">Preço: {{ number_format($prato->preco, 2, ',', '.') }} €</span><br>
                        <span class="calorias">Calorias: {{ $prato->calorias }} cal</span><br>
                        @if($prato->descricao)
                            <span class="descricao">{{ $prato->descricao }}</span>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    @endforeach
</div>
@endsection
