<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produit extends Model
{
    use HasFactory;

    protected $table = 'produit';
    protected $primaryKey = 'id_produit';
    public $timestamps = true;
    public $incrementing = true; // Assure que c'est un auto-increment

    protected $fillable = [
        'nom',
        'image',
        'id_categorie',
        'id_unite',
        'id_taxe',
        'stock_actuel', // Ajouté car dans la migration il a une valeur par défaut
    ];

    protected $appends = ['prix_vente', 'prix_revient', 'stock_calcule']; // Stock calculé renommé pour éviter conflit

    /**
     * Relation avec la catégorie
     */
    public function categorie()
    {
        return $this->belongsTo(Categorie::class, 'id_categorie', 'id_categorie');
    }

    /**
     * Relation avec l'unité de mesure
     */
    public function unite()
    {
        return $this->belongsTo(UniteMesure::class, 'id_unite');
    }

    /**
     * Relation avec la taxe
     */
    public function taxe()
    {
        return $this->belongsTo(Taxe::class, 'id_taxe');
    }

    /**
     * Relation avec les stocks par dépôt
     */
    public function stockDepots()
    {
        return $this->hasMany(StockDepot::class, 'id_produit');
    }

    /**
     * Historique des prix
     */
    public function historiquePrix()
    {
        return $this->hasMany(HistoriquePrix::class, 'id_produit');
    }

    /**
     * Mouvements de stock
     */
    public function mouvementStocks()
    {
        return $this->hasMany(MouvementStock::class, 'id_produit');
    }

    /**
     * Détails des ventes
     */
    public function detailsVentes()
    {
        return $this->hasMany(DetailsVente::class, 'id_produit');
    }

    /**
     * Accesseur pour le prix de vente actuel
     */
    public function getPrixVenteAttribute()
    {
        $prixActuel = $this->historiquePrix()
            ->whereNull('date_fin')
            ->orderBy('date_debut', 'desc')
            ->first();
            
        return $prixActuel ? $prixActuel->prix_vente : 0;
    }

    /**
     * Accesseur pour le prix de revient actuel (CUMP)
     */
    public function getPrixRevientAttribute()
    {
        $prixActuel = $this->historiquePrix()
            ->whereNull('date_fin')
            ->orderBy('date_debut', 'desc')
            ->first();
            
        return $prixActuel ? $prixActuel->prix_achat : 0;
    }

    /**
     * Accesseur pour compatibilité ascendante
     */
    public function getPrixActuelAttribute()
    {
        return $this->prix_vente;
    }

    /**
     * Accesseur pour le stock calculé (renommé pour éviter conflit avec stock_actuel)
     */
    public function getStockCalculeAttribute()
    {
        $entrees = $this->mouvementStocks()
            ->where('type_mouvement_stock', 'entree')
            ->sum('quantite');
            
        $sorties = $this->mouvementStocks()
            ->where('type_mouvement_stock', 'sortie')
            ->sum('quantite');
            
        return $entrees - $sorties;
    }

}