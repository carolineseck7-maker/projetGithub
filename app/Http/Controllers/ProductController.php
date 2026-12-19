<?php

namespace App\Http\Controllers;

use App\Exports\ProductsExport;
use App\Imports\ProductsImport;
use App\Models\Product;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Validators\ValidationException;

class ProductController extends Controller
{
    // Page d'accueil : liste des produits
    public function index()
    {
        $products = Product::with('categorie')->latest()->paginate(9);

        return view('products.index', compact('products'));
    }

    // Page d'un produit
    public function show(Product $product)
    {
        $product->load('categorie');

        $similaires = Product::where('category_id', $product->category_id)
            ->whereKeyNot($product->id)
            ->latest()
            ->take(3)
            ->get();

        return view('products.show', compact('product', 'similaires'));
    }

    // Téléchargement de la liste des produits au format Excel
    public function export()
    {
        return Excel::download(new ProductsExport, 'produits.xlsx');
    }

    // Formulaire d'import
    public function importForm()
    {
        return view('products.import');
    }

    // Traitement de l'import
    public function import(Request $request)
    {
        $request->validate([
            'fichier' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:5120'],
        ], [
            'fichier.required' => 'Choisissez un fichier à importer.',
            'fichier.mimes'    => 'Le fichier doit être au format .xlsx, .xls ou .csv.',
            'fichier.max'      => 'Le fichier ne doit pas dépasser 5 Mo.',
        ]);

        try {
            Excel::import(new ProductsImport, $request->file('fichier'));
        } catch (ValidationException $e) {
            $erreurs = [];
            foreach ($e->failures() as $failure) {
                $erreurs[] = 'Ligne '.$failure->row().' : '.implode(', ', $failure->errors());
            }

            return back()->withErrors(['import' => $erreurs]);
        }

        return redirect()->route('home')->with('succes', 'Les produits ont été importés.');
    }
}
