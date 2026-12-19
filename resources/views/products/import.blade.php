@extends('layouts.app')

@section('title', 'Importer des produits')

@section('contenu')
    <h1>Importer des produits</h1>
    <p class="sous-titre">Envoyez un fichier Excel ou CSV. Un produit qui existe déjà (même nom) est mis à jour.</p>

    @if ($errors->has('import'))
        <div class="alerte erreur" role="alert">
            L'import a échoué. Corrigez ces lignes puis recommencez :
            <ul>
                @foreach ($errors->get('import')[0] as $erreur)
                    <li>{{ $erreur }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($errors->has('fichier'))
        <div class="alerte erreur" role="alert">{{ $errors->first('fichier') }}</div>
    @endif

    <form class="formulaire" action="{{ route('products.import') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <label for="fichier">Fichier (.xlsx, .xls ou .csv)</label>
        <input type="file" id="fichier" name="fichier" accept=".xlsx,.xls,.csv" required>
        <button type="submit" class="bouton">Importer</button>
    </form>

    <h2 style="margin-top:36px">Format attendu</h2>
    <p>La première ligne doit contenir ces en-têtes :</p>
    <table class="modele">
        <thead>
            <tr><th>nom</th><th>description</th><th>photo</th><th>categorie</th></tr>
        </thead>
        <tbody>
            <tr><td>Casque audio</td><td>Casque sans fil</td><td>https://…/casque.jpg</td><td>Audio</td></tr>
        </tbody>
    </table>
    <p>La colonne <strong>photo</strong> accepte une URL complète ou un chemin du dossier <code>storage/app/public</code>. La catégorie est créée automatiquement si elle n'existe pas.</p>
@endsection
