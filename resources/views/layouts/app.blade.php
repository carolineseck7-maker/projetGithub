<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Boutique')</title>
    <style>
        :root {
            --fond: #f7f7f5;
            --carte: #ffffff;
            --texte: #1d2a2e;
            --discret: #5d6b70;
            --ligne: #dfe3e1;
            --accent: #1f6f78;
            --accent-fonce: #17565d;
            --erreur: #a3322b;
            --succes: #24663b;
        }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: system-ui, -apple-system, "Segoe UI", sans-serif; background: var(--fond); color: var(--texte); line-height: 1.55; }
        a { color: var(--accent); }
        a:focus-visible, button:focus-visible, input:focus-visible { outline: 3px solid var(--accent); outline-offset: 2px; }
        .conteneur { max-width: 1080px; margin: 0 auto; padding: 0 20px; }
        header.site { background: var(--carte); border-bottom: 1px solid var(--ligne); }
        header.site .conteneur { display: flex; align-items: center; justify-content: space-between; height: 64px; }
        header.site .logo { font-size: 1.25rem; font-weight: 700; color: var(--texte); text-decoration: none; }
        header.site nav a { margin-left: 18px; text-decoration: none; font-weight: 500; }
        main { padding: 32px 0 56px; }
        h1 { font-size: 2rem; margin: 0 0 8px; line-height: 1.2; }
        .sous-titre { color: var(--discret); margin: 0 0 28px; }
        .grille { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 24px; }
        .carte { display: block; background: var(--carte); border: 1px solid var(--ligne); border-radius: 6px; overflow: hidden; text-decoration: none; color: inherit; }
        .carte:hover { border-color: var(--accent); }
        .carte .visuel { aspect-ratio: 4 / 3; background: #e9edeb; display: flex; align-items: center; justify-content: center; color: var(--discret); }
        .carte .visuel img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .carte .corps { padding: 14px 16px 18px; }
        .carte h2 { font-size: 1.1rem; margin: 4px 0 6px; }
        .carte p { margin: 0; color: var(--discret); font-size: .95rem; }
        .etiquette { display: inline-block; font-size: .8rem; padding: 2px 9px; border-radius: 999px; background: #e3f0f1; color: var(--accent-fonce); }
        .bouton { display: inline-block; background: var(--accent); color: #fff; border: 0; padding: 10px 18px; border-radius: 4px; font-size: 1rem; cursor: pointer; text-decoration: none; }
        .bouton:hover { background: var(--accent-fonce); }
        .alerte { padding: 12px 16px; border-radius: 4px; margin-bottom: 20px; border: 1px solid; }
        .alerte.succes { background: #e7f4ec; border-color: #b6dcc3; color: var(--succes); }
        .alerte.erreur { background: #fbeceb; border-color: #efc3c0; color: var(--erreur); }
        .alerte ul { margin: 6px 0 0; padding-left: 20px; }
        .detail { display: grid; grid-template-columns: 1fr 1fr; gap: 36px; align-items: start; }
        .detail .photo { background: #e9edeb; border-radius: 6px; overflow: hidden; aspect-ratio: 4 / 3; display: flex; align-items: center; justify-content: center; color: var(--discret); }
        .detail .photo img { width: 100%; height: 100%; object-fit: cover; }
        .detail .texte { max-width: 60ch; white-space: pre-line; }
        .retour { display: inline-block; margin-bottom: 20px; }
        .formulaire { background: var(--carte); border: 1px solid var(--ligne); border-radius: 6px; padding: 24px; max-width: 640px; }
        .formulaire label { display: block; font-weight: 600; margin-bottom: 8px; }
        .formulaire input[type=file] { display: block; margin-bottom: 18px; }
        table.modele { border-collapse: collapse; margin: 12px 0 0; font-size: .92rem; }
        table.modele th, table.modele td { border: 1px solid var(--ligne); padding: 6px 12px; text-align: left; }
        table.modele th { background: #eef1ef; }
        .pagination-zone { margin-top: 32px; }
        .pagination-zone nav svg { width: 18px; height: 18px; }
        footer.site { border-top: 1px solid var(--ligne); padding: 20px 0; color: var(--discret); font-size: .9rem; }
        @media (max-width: 720px) { .detail { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <header class="site">
        <div class="conteneur">
            <a class="logo" href="{{ route('home') }}">Boutique</a>
            <nav>
                <a href="{{ route('home') }}">Produits</a>
                @auth
                    <a href="{{ route('products.import.form') }}">Importer des produits</a>
                @endauth
            </nav>
        </div>
    </header>

    <main>
        <div class="conteneur">
            @if (session('succes'))
                <div class="alerte succes" role="status">{{ session('succes') }}</div>
            @endif

            @yield('contenu')
        </div>
    </main>

    <footer class="site">
        <div class="conteneur">© {{ date('Y') }} Boutique</div>
    </footer>
</body>
</html>
