<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use App\Models\DemandeAchat;
use App\Models\BonCommande;
use App\Models\StockDepot;
use App\Models\StockDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Valeur totale du stock (Prix de revient CUMP * quantité)
        $valeurStock = 0;
        $produits = Produit::all();
        foreach ($produits as $produit) {
            $valeurStock += $produit->prix_revient * $produit->stock_calcule;
        }

        // 2. Produits en rupture (stock < seuil, ici arbitrairement < 5)
        $produitsEnRupture = Produit::where('stock_actuel', '<', 5)->count();

        // 3. DA en attente
        $daEnAttente = DemandeAchat::where('statut', 'en_attente')->count();

        // 4. BC en attente de réception
        $bcEnAttente = BonCommande::whereIn('statut', ['en_attente', 'approuve'])->count();

        // 5. Répartition du stock par dépôt
        $stockParDepot = StockDepot::with('depot')
            ->select('id_depot', DB::raw('SUM(quantite) as total_quantite'))
            ->groupBy('id_depot')
            ->get();

        // 6. Alertes de péremption (DLUO dans les 30 prochains jours)
        $alertesPeremption = StockDetail::with(['produit', 'depot'])
            ->whereNotNull('date_peremption')
            ->where('date_peremption', '<=', now()->addDays(30))
            ->where('quantite', '>', 0)
            ->get();

        // 7. Profit total (Marge brute sur les ventes)
        $ventesStats = DB::table('details_vente')
            ->select(
                DB::raw('SUM(prix_unitaire * quantite) as total_ca'),
                DB::raw('SUM((prix_unitaire - prix_revient) * quantite) as total_profit'),
                DB::raw('AVG((prix_unitaire - prix_revient) / NULLIF(prix_unitaire, 0) * 100) as avg_taux_marge')
            )
            ->first();

        $profitTotal = $ventesStats->total_profit ?? 0;
        $caTotal = $ventesStats->total_ca ?? 0;
        $tauxMargeMoyen = $ventesStats->avg_taux_marge ?? 0;

        // 8. Top 5 produits les plus rentables
        $topProduitsRentables = DB::table('details_vente')
            ->join('produit', 'details_vente.id_produit', '=', 'produit.id_produit')
            ->select(
                'produit.nom',
                DB::raw('SUM((details_vente.prix_unitaire - details_vente.prix_revient) * details_vente.quantite) as profit_total'),
                DB::raw('SUM(details_vente.quantite) as qte_vendue')
            )
            ->groupBy('produit.id_produit', 'produit.nom')
            ->orderByDesc('profit_total')
            ->limit(5)
            ->get();

        // 9. Données pour le graphique (7 derniers jours)
        $chartData = DB::table('ticket')
            ->join('details_vente', 'ticket.id_ticket', '=', 'details_vente.id_ticket')
            ->select(
                DB::raw('DATE(ticket.date_vente) as date'),
                DB::raw('SUM(details_vente.prix_unitaire * details_vente.quantite) as ca'),
                DB::raw('SUM((details_vente.prix_unitaire - details_vente.prix_revient) * details_vente.quantite) as profit')
            )
            ->where('ticket.date_vente', '>=', now()->subDays(7))
            ->groupBy(DB::raw('DATE(ticket.date_vente)'))
            ->orderBy('date')
            ->get();

        return view('dashboard', compact(
            'valeurStock',
            'produitsEnRupture',
            'daEnAttente',
            'bcEnAttente',
            'stockParDepot',
            'alertesPeremption',
            'profitTotal',
            'caTotal',
            'tauxMargeMoyen',
            'topProduitsRentables',
            'chartData'
        ));
    }
}
