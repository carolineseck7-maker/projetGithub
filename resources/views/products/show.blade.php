@extends('layouts.app')

@section('title', $product->nom)

@section('contenu')
    <a class="retour" href="{{ route('home') }}">Retour aux produits</a>

    <div class="detail">
        <div class="photo">
            @if ($product->photo_url)
                <img src="{{ $product->photo_url }}" alt="{{ $product->nom }}">
            @else
                <span>Pas de photo</span>
            @endif
        </div>

        <div>
            @if ($product->categorie)
                <span class="etiquette">{{ $product->categorie->nom }}</span>
            @endif
            <h1>{{ $product->nom }}</h1>
            <div class="texte">{{ $product->description ?: 'Aucune description pour ce produit.' }}</div>
        </div>
    </div>

    @if ($similaires->isNotEmpty())
        <h2 style="margin-top:48px">Dans la même catégorie</h2>
        <div class="grille" style="margin-top:16px">
            @foreach ($similaires as $autre)
                <a class="carte" href="{{ route('products.show', $autre) }}">
                    <div class="visuel">
                        @if ($autre->photo_url)
                            <img src="{{ $autre->photo_url }}" alt="{{ $autre->nom }}" loading="lazy">
                        @else
                            <span>Pas de photo</span>
                        @endif
                    </div>
                    <div class="corps">
                        <h2>{{ $autre->nom }}</h2>
                    </div>
                </a>
            @endforeach
        </div>
    @endif
@endsection
