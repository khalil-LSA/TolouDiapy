<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Categorie;
use App\Models\Produit;
use App\Models\Commande;
use App\Models\LigneCommande;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Création des utilisateurs (Clients et Admins)
        User::factory()->create([
            'email' => 'passer123@gmail.com',
            'password' => Hash::make('passer@123'),
            'nom' => 'Admin User',
        ]);
        
        User::factory(4)->create();

        // 2. Création des catégories avec images
        $categories = [
            [
                'nom_categorie' => 'Élevage - Bœuf',
                'image' => 'https://images.unsplash.com/photo-1588347785102-68f6c4d851f3?w=600',
                'etat' => 'Actif',
            ],
            [
                'nom_categorie' => 'Élevage - Mouton',
                'image' => 'https://images.unsplash.com/photo-1588943211346-0908a1fb0b01?w=600',
                'etat' => 'Actif',
            ],
            [
                'nom_categorie' => 'Élevage - Volailles',
                'image' => 'https://images.unsplash.com/photo-1548550023-2bdb3c5beed7?w=600',
                'etat' => 'Actif',
            ],
            [
                'nom_categorie' => 'Produits Laitiers',
                'image' => 'https://images.unsplash.com/photo-1628088062854-d1870b4553da?w=600',
                'etat' => 'Actif',
            ],
            [
                'nom_categorie' => 'Légumes Frais',
                'image' => 'https://images.unsplash.com/photo-1540420773420-3366772f4999?w=600',
                'etat' => 'Actif',
            ],
            [
                'nom_categorie' => 'Fruits de Saison',
                'image' => 'https://images.unsplash.com/photo-1619566636858-adf3ef46400b?w=600',
                'etat' => 'Actif',
            ],
            [
                'nom_categorie' => 'Épices & Aromates',
                'image' => 'https://images.unsplash.com/photo-1596040033229-a9821ebd058d?w=600',
                'etat' => 'Actif',
            ],
        ];

        foreach ($categories as $cat) {
            Categorie::create($cat);
        }

        // 3. Création des produits avec images
        $produits = [
            // Bœuf (categorie_id: 1)
            [
                'nom_produit' => 'Entrecôte de Bœuf',
                'description' => 'Entrecôte premium de bœuf local nourri à l\'herbe. Viande tendre et savoureuse.',
                'image' => 'https://images.unsplash.com/photo-1603048297172-c92544798d5a?w=400',
                'prix_unitaire' => 8000,
                'stock_disponible' => 25,
                'statut' => 'Disponible',
                'categorie_id' => 1,
            ],
            [
                'nom_produit' => 'Viande Hachée Bœuf',
                'description' => 'Viande hachée fraîche 100% bœuf local. Idéale pour vos préparations.',
                'image' => 'https://images.unsplash.com/photo-1615937657715-bc7b4b7962c1?w=400',
                'prix_unitaire' => 3500,
                'stock_disponible' => 40,
                'statut' => 'Disponible',
                'categorie_id' => 1,
            ],
            [
                'nom_produit' => 'Côtes de Bœuf',
                'description' => 'Côtes de bœuf généreuses, parfaites pour le grill ou le four.',
                'image' => 'https://images.unsplash.com/photo-1544025162-d76694265947?w=400',
                'prix_unitaire' => 6500,
                'stock_disponible' => 15,
                'statut' => 'Disponible',
                'categorie_id' => 1,
            ],
            [
                'nom_produit' => 'Foie de Bœuf',
                'description' => 'Foie de bœuf frais, riche en fer et vitamines.',
                'image' => 'https://images.unsplash.com/photo-1602470520998-f4a52199a3d6?w=400',
                'prix_unitaire' => 2500,
                'stock_disponible' => 20,
                'statut' => 'Disponible',
                'categorie_id' => 1,
            ],

            // Mouton (categorie_id: 2)
            [
                'nom_produit' => 'Gigot de Mouton',
                'description' => 'Gigot de mouton ladoum tendre et savoureux, idéal pour les grandes occasions.',
                'image' => 'https://images.unsplash.com/photo-1602470520998-f4a52199a3d6?w=400',
                'prix_unitaire' => 16000,
                'stock_disponible' => 10,
                'statut' => 'Disponible',
                'categorie_id' => 2,
            ],
            [
                'nom_produit' => 'Côtelettes de Mouton',
                'description' => 'Pack de 6 côtelettes de mouton, parfaites pour le grill.',
                'image' => 'https://images.unsplash.com/photo-1597833082070-09dc84b037ed?w=400',
                'prix_unitaire' => 7500,
                'stock_disponible' => 20,
                'statut' => 'Disponible',
                'categorie_id' => 2,
            ],
            [
                'nom_produit' => 'Épaule de Mouton',
                'description' => 'Épaule de mouton pour un méchoui parfait ou un tajine savoureux.',
                'image' => 'https://images.unsplash.com/photo-1615937657715-bc7b4b7962c1?w=400',
                'prix_unitaire' => 12000,
                'stock_disponible' => 8,
                'statut' => 'Disponible',
                'categorie_id' => 2,
            ],

            // Volailles (categorie_id: 3)
            [
                'nom_produit' => 'Poulet Fermier',
                'description' => 'Poulet fermier élevé en plein air, ~1.5kg prêt à cuire.',
                'image' => 'https://images.unsplash.com/photo-1587593810167-a84920ea0781?w=400',
                'prix_unitaire' => 4500,
                'stock_disponible' => 50,
                'statut' => 'Disponible',
                'categorie_id' => 3,
            ],
            [
                'nom_produit' => 'Pintade Fermière',
                'description' => 'Pintade fermière savoureuse, viande ferme et goûteuse.',
                'image' => 'https://images.unsplash.com/photo-1604503468506-a8da13d82791?w=400',
                'prix_unitaire' => 5500,
                'stock_disponible' => 25,
                'statut' => 'Disponible',
                'categorie_id' => 3,
            ],
            [
                'nom_produit' => 'Cuisses de Poulet',
                'description' => 'Pack de 6 cuisses de poulet fermier, idéales pour le yassa.',
                'image' => 'https://images.unsplash.com/photo-1569691105751-88df003de7a6?w=400',
                'prix_unitaire' => 3500,
                'stock_disponible' => 35,
                'statut' => 'Disponible',
                'categorie_id' => 3,
            ],

            // Produits Laitiers (categorie_id: 4)
            [
                'nom_produit' => 'Œufs Fermiers',
                'description' => 'Plateau de 30 œufs fermiers frais du jour.',
                'image' => 'https://images.unsplash.com/photo-1582722872445-44dc5f7e3c8f?w=400',
                'prix_unitaire' => 3000,
                'stock_disponible' => 100,
                'statut' => 'Disponible',
                'categorie_id' => 4,
            ],
            [
                'nom_produit' => 'Lait Frais',
                'description' => 'Bidon de 1L de lait frais de vache, non pasteurisé.',
                'image' => 'https://images.unsplash.com/photo-1563636619-e9143da7973b?w=400',
                'prix_unitaire' => 1000,
                'stock_disponible' => 60,
                'statut' => 'Disponible',
                'categorie_id' => 4,
            ],
            [
                'nom_produit' => 'Lait Caillé (Thiakry)',
                'description' => 'Pot de 500g de lait caillé traditionnel pour votre thiakry.',
                'image' => 'https://images.unsplash.com/photo-1565958011703-44f9829ba187?w=400',
                'prix_unitaire' => 800,
                'stock_disponible' => 40,
                'statut' => 'Disponible',
                'categorie_id' => 4,
            ],

            // Légumes (categorie_id: 5)
            [
                'nom_produit' => 'Tomates Cerises',
                'description' => 'Barquette de 500g de tomates cerises bio, fraîchement cueillies.',
                'image' => 'https://images.unsplash.com/photo-1592924357228-91a4daadcfea?w=400',
                'prix_unitaire' => 1500,
                'stock_disponible' => 45,
                'statut' => 'Disponible',
                'categorie_id' => 5,
            ],
            [
                'nom_produit' => 'Carottes Bio',
                'description' => 'Botte de 1kg de carottes bio cultivées naturellement.',
                'image' => 'https://images.unsplash.com/photo-1598170845058-32b9d6a5da37?w=400',
                'prix_unitaire' => 800,
                'stock_disponible' => 60,
                'statut' => 'Disponible',
                'categorie_id' => 5,
            ],
            [
                'nom_produit' => 'Oignons Rouges',
                'description' => 'Filet de 2kg d\'oignons rouges du terroir sénégalais.',
                'image' => 'https://images.unsplash.com/photo-1518977956812-cd3dbadaaf31?w=400',
                'prix_unitaire' => 1200,
                'stock_disponible' => 80,
                'statut' => 'Disponible',
                'categorie_id' => 5,
            ],
            [
                'nom_produit' => 'Aubergines',
                'description' => 'Aubergines fraîches du potager, parfaites pour vos plats.',
                'image' => 'https://images.unsplash.com/photo-1590165482129-1b8b27698780?w=400',
                'prix_unitaire' => 300,
                'stock_disponible' => 70,
                'statut' => 'Disponible',
                'categorie_id' => 5,
            ],

            // Fruits (categorie_id: 6)
            [
                'nom_produit' => 'Mangues Kent',
                'description' => 'Mangues Kent juteuses et sucrées, environ 500g par pièce.',
                'image' => 'https://images.unsplash.com/photo-1553279768-865429fa0078?w=400',
                'prix_unitaire' => 500,
                'stock_disponible' => 100,
                'statut' => 'Disponible',
                'categorie_id' => 6,
            ],
            [
                'nom_produit' => 'Papayes',
                'description' => 'Papayes mûres à point, riches en vitamines.',
                'image' => 'https://images.unsplash.com/photo-1587132137056-bfbf0166836e?w=400',
                'prix_unitaire' => 700,
                'stock_disponible' => 50,
                'statut' => 'Disponible',
                'categorie_id' => 6,
            ],
            [
                'nom_produit' => 'Oranges',
                'description' => 'Filet de 2kg d\'oranges juteuses pour vos jus frais.',
                'image' => 'https://images.unsplash.com/photo-1603833665858-e61d17a86224?w=400',
                'prix_unitaire' => 1500,
                'stock_disponible' => 65,
                'statut' => 'Disponible',
                'categorie_id' => 6,
            ],
            [
                'nom_produit' => 'Bananes Plantain',
                'description' => 'Régime de 6 bananes plantain, idéales pour l\'alloco.',
                'image' => 'https://images.unsplash.com/photo-1571771894821-ce9b6c11b08e?w=400',
                'prix_unitaire' => 1000,
                'stock_disponible' => 40,
                'statut' => 'Disponible',
                'categorie_id' => 6,
            ],

            // Épices (categorie_id: 7)
            [
                'nom_produit' => 'Piment Frais',
                'description' => 'Sachet de 100g de piment frais du jardin.',
                'image' => 'https://images.unsplash.com/photo-1599909533681-74a182523d00?w=400',
                'prix_unitaire' => 200,
                'stock_disponible' => 90,
                'statut' => 'Disponible',
                'categorie_id' => 7,
            ],
            [
                'nom_produit' => 'Gingembre Frais',
                'description' => '250g de gingembre frais pour vos infusions et plats.',
                'image' => 'https://images.unsplash.com/photo-1615485500704-8e990f9900f7?w=400',
                'prix_unitaire' => 500,
                'stock_disponible' => 55,
                'statut' => 'Disponible',
                'categorie_id' => 7,
            ],
            [
                'nom_produit' => 'Persil & Coriandre',
                'description' => 'Botte fraîche de persil et coriandre du potager.',
                'image' => 'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=400',
                'prix_unitaire' => 150,
                'stock_disponible' => 80,
                'statut' => 'Disponible',
                'categorie_id' => 7,
            ],
            [
                'nom_produit' => 'Ail Local',
                'description' => 'Tresse de 200g d\'ail local parfumé.',
                'image' => 'https://images.unsplash.com/photo-1599909533681-74a182523d00?w=400',
                'prix_unitaire' => 600,
                'stock_disponible' => 45,
                'statut' => 'Disponible',
                'categorie_id' => 7,
            ],
        ];

        foreach ($produits as $prod) {
            Produit::create($prod);
        }

        // 4. Création des commandes
        Commande::factory(4)->create();

        // 5. Création des lignes de commande
        LigneCommande::factory(4)->create();
    }
}
