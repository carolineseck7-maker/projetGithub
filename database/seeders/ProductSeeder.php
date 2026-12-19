<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $catalogue = [
            'Audio' => [
                'description' => 'Casques, enceintes et accessoires audio.',
                'produits' => [
                    ['Casque audio sans fil', 'Casque Bluetooth avec réduction de bruit et 30 heures d\'autonomie.', 'casque'],
                    ['Enceinte portable', 'Enceinte résistante à l\'eau avec un son à 360 degrés.', 'enceinte'],
                    ['Écouteurs intra-auriculaires', 'Écouteurs légers avec boîtier de charge et micro intégré.', 'ecouteurs'],
                ],
            ],
            'Informatique' => [
                'description' => 'Périphériques et accessoires pour ordinateur.',
                'produits' => [
                    ['Clavier mécanique', 'Clavier compact avec switches silencieux et rétroéclairage.', 'clavier'],
                    ['Souris ergonomique', 'Souris verticale pour réduire la fatigue du poignet.', 'souris'],
                    ['Webcam Full HD', 'Webcam 1080p avec microphone et cache de confidentialité.', 'webcam'],
                ],
            ],
            'Maison' => [
                'description' => 'Objets utiles et décoratifs pour la maison.',
                'produits' => [
                    ['Lampe de bureau LED', 'Lampe orientable avec trois températures de couleur.', 'lampe'],
                    ['Théière en fonte', 'Théière de 1 litre avec filtre inox amovible.', 'theiere'],
                    ['Plaid en laine', 'Plaid doux et chaud, idéal pour les soirées d\'hiver.', 'plaid'],
                ],
            ],
        ];

        foreach ($catalogue as $nomCategorie => $data) {
            $categorie = Category::updateOrCreate(
                ['nom' => $nomCategorie],
                ['description' => $data['description']]
            );

            foreach ($data['produits'] as [$nom, $description, $image]) {
                // updateOrCreate : on peut relancer le seeder sans créer de doublons
                Product::updateOrCreate(
                    ['nom' => $nom],
                    [
                        'description'  => $description,
                        'photo'        => "https://picsum.photos/seed/{$image}/800/600",
                        'categorie_id' => $categorie->id,
                    ]
                );
            }
        }
    }
}