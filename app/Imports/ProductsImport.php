<?php

namespace App\Imports;

use App\Models\Category;
use App\Models\Product;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

/**
 * Colonnes attendues (1ère ligne du fichier) :
 * nom | description | photo | categorie
 */
class ProductsImport implements ToModel, WithHeadingRow, WithValidation
{
    public function model(array $row)
    {
        // Crée la catégorie si elle n'existe pas encore
        $category = Category::firstOrCreate(['nom' => trim($row['categorie'])]);

        // Met à jour le produit s'il existe déjà (même nom), sinon le crée
        Product::updateOrCreate(
            ['nom' => trim($row['nom'])],
            [
                'description'  => $row['description'] ?? null,
                'photo'        => $row['photo'] ?? null,
                'categorie_id' => $category->id,
            ]
        );

        // Le produit est déjà enregistré ci-dessus
        return null;
    }

    public function rules(): array
    {
        return [
            'nom'         => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'photo'       => ['nullable', 'string', 'max:255'],
            'categorie'   => ['required', 'string', 'max:255'],
        ];
    }

    public function customValidationMessages(): array
    {
        return [
            'nom.required'       => 'Le nom du produit est obligatoire.',
            'categorie.required' => 'La catégorie du produit est obligatoire.',
        ];
    }
}
