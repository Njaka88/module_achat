<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // 1. Roles
        $this->call([
            RoleSeeder::class,
        ]);

        // 2. Users (Admin + 100 clients/users)
        \App\Models\User::factory()->create([
            'nom' => 'Admin',
            'prenom' => 'System',
            'numero' => '0340000000',
            'id_role' => 4,
        ]);
        \App\Models\User::factory(100)->create();

        // 3. Referentials
        $categories = \App\Models\Categorie::factory(10)->create();
        $unites = \App\Models\UniteMesure::factory(5)->create();
        $taxes = \App\Models\Taxe::factory(3)->create();
        $fournisseurs = \App\Models\Fournisseur::factory(20)->create();
        $depots = \App\Models\Depot::factory(5)->create();

        // 4. Products with Prices
        $produits = \App\Models\Produit::factory(50)->make()->each(function ($produit) use ($categories, $unites, $taxes) {
            $produit->id_categorie = $categories->random()->id_categorie;
            $produit->id_unite = $unites->random()->id_unite;
            $produit->id_taxe = $taxes->random()->id_taxe;
            $produit->save();

            // Create current price
            \App\Models\HistoriquePrix::factory()->create([
                'id_produit' => $produit->id_produit,
                'date_debut' => now()->subMonths(6),
                'date_fin' => null,
            ]);
        });

        // 5. Sales (Tickets + Details)
        $users = \App\Models\User::all();
        \App\Models\Ticket::factory(500)->make()->each(function ($ticket) use ($users, $produits) {
            $ticket->id_client = $users->random()->id_users;
            $ticket->save();

            $totalTicket = 0;
            $itemsCount = rand(1, 5);
            $selectedProduits = $produits->random($itemsCount);

            foreach ($selectedProduits as $produit) {
                $quantite = rand(1, 10);
                $prixVente = $produit->prix_vente;
                $prixRevient = $produit->prix_revient;

                \App\Models\DetailsVente::create([
                    'id_produit' => $produit->id_produit,
                    'id_ticket' => $ticket->id_ticket,
                    'quantite' => $quantite,
                    'qte' => $quantite,
                    'prix_unitaire' => $prixVente,
                    'total_ligne' => $quantite * $prixVente,
                    'prix_revient' => $prixRevient,
                ]);

                $totalTicket += ($quantite * $prixVente);
            }

            $ticket->update(['total' => $totalTicket]);
        });

        // 6. Purchase Orders (Bons de commande + Details)
        \App\Models\BonCommande::factory(100)->make()->each(function ($bc) use ($fournisseurs, $produits) {
            $bc->id_fournisseur = $fournisseurs->random()->id_fournisseur;
            $bc->save();

            $totalHt = 0;
            $totalTva = 0;
            $itemsCount = rand(3, 10);
            $selectedProduits = $produits->random($itemsCount);

            foreach ($selectedProduits as $produit) {
                $quantite = rand(10, 100);
                $prixAchat = $produit->prix_revient > 0 ? $produit->prix_revient : rand(1000, 50000);
                $tauxTva = $produit->taxe ? $produit->taxe->taux : 0;

                $ligneHt = $quantite * $prixAchat;
                $ligneTva = $ligneHt * ($tauxTva / 100);

                \App\Models\DetailsBonCommande::create([
                    'id_bc' => $bc->id_bc,
                    'id_produit' => $produit->id_produit,
                    'quantite_commandee' => $quantite,
                    'quantite_recue' => $bc->statut == 'recu_total' ? $quantite : ($bc->statut == 'recu_partiel' ? rand(0, $quantite) : 0),
                    'prix_unitaire_ht' => $prixAchat,
                    'total_ligne_ht' => $ligneHt,
                ]);

                $totalHt += $ligneHt;
                $totalTva += $ligneTva;
            }

            $bc->update([
                'total_ht' => $totalHt,
                'total_tva' => $totalTva,
                'total_ttc' => $totalHt + $totalTva,
            ]);
        });

        // 7. Demandes d'Achat
        \App\Models\DemandeAchat::factory(50)->make()->each(function ($da) use ($users, $produits) {
            $da->id_demandeur = $users->random()->id_users;
            $da->save();

            $selectedProduits = $produits->random(rand(1, 8));
            foreach ($selectedProduits as $produit) {
                \App\Models\DetailsDemandeAchat::create([
                    'id_da' => $da->id_da,
                    'id_produit' => $produit->id_produit,
                    'quantite' => rand(5, 50),
                ]);
            }
        });

        // 8. Virements de stock
        \App\Models\Virement::factory(40)->make()->each(function ($virement) use ($depots, $produits) {
            $depotDepart = $depots->random();
            $depotArrivee = $depots->where('id_depot', '!=', $depotDepart->id_depot)->random();
            
            $virement->id_depot_depart = $depotDepart->id_depot;
            $virement->id_depot_arrivee = $depotArrivee->id_depot;
            $virement->save();

            $selectedProduits = $produits->random(rand(1, 5));
            foreach ($selectedProduits as $produit) {
                \App\Models\DetailsVirement::create([
                    'id_virement' => $virement->id_virement,
                    'id_produit' => $produit->id_produit,
                    'quantite' => rand(1, 20),
                ]);
            }
        });

        // 9. Inventaires
        \App\Models\Inventaire::factory(20)->make()->each(function ($inv) use ($depots, $produits) {
            $inv->id_depot = $depots->random()->id_depot;
            $inv->save();

            $selectedProduits = $produits->random(rand(5, 15));
            foreach ($selectedProduits as $produit) {
                $theorique = rand(0, 200);
                $reel = rand(0, 200);
                \App\Models\DetailsInventaire::create([
                    'id_inventaire' => $inv->id_inventaire,
                    'id_produit' => $produit->id_produit,
                    'stock_theorique' => $theorique,
                    'stock_reel' => $reel,
                    'ecart' => $reel - $theorique,
                ]);
            }
        });

        // 10. Livraisons
        $tickets = \App\Models\Ticket::all();
        \App\Models\Livraison::factory(150)->make()->each(function ($livraison) use ($tickets, $users) {
            $livraison->id_ticket = $tickets->random()->id_ticket;
            $livraison->livreur_id = $users->random()->id_users;
            $livraison->save();
        });

        // 11. Mouvements de Stock
        \App\Models\MouvementStock::factory(300)->make()->each(function ($mouv) use ($produits, $categories, $depots) {
            $mouv->id_produit = $produits->random()->id_produit;
            $mouv->id_categorie = $categories->random()->id_categorie;
            $mouv->id_depot = $depots->random()->id_depot;
            $mouv->save();
        });
    }
}
