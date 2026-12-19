@extends('layouts.boutique')

@section('title', 'Nos produits')

@section('contenu')
    <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:16px; flex-wrap:wrap;">
        <div>
            <h1>Nos produits</h1>
            <p class="sous-titre">Choisissez un produit pour voir sa fiche détaillée.</p>
        </div>
        <a class="bouton" href="{{ route('products.export') }}">Télécharger la liste en Excel</a>
    </div>

    @if ($products->isEmpty())
        <p>Aucun produit pour le moment.
            @auth
                <a href="{{ route('products.import.form') }}">Importer une liste de produits</a>
            @endauth
        </p>
    @else
        <div class="grille">
            @foreach ($products as $product)
                <a class="carte" href="{{ route('products.show', $product) }}">
                    <div class="visuel">
                        @if ($product->photo_url)
                            <img src="{{ $product->photo_url }}" alt="{{ $product->nom }}" loading="lazy">
                        @else
                            <span>Pas de photo</span>
                        @endif
                    </div>
                    <div class="corps">
                        @if ($product->categorie)
                            <span class="etiquette">{{ $product->categorie->nom }}</span>
                        @endif
                        <h2>{{ $product->nom }}</h2>
                        <p>{{ \Illuminate\Support\Str::limit($product->description, 80) }}</p>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="pagination-zone">
            {{ $products->links() }}
        </div>
    @endif
@endsection
