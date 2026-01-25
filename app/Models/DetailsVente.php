<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailsVente extends Model
{
    use HasFactory;

    protected $table = 'details_vente';
    protected $primaryKey = 'id_details_vente';
    public $timestamps = false;

    protected $fillable = [
        'id_produit',
        'id_ticket',
        'quantite',
        'prix_unitaire',
        'prix_revient',
        'total_ligne',
    ];

    /**
     * Marge brute unitaire
     */
    public function getMargeUnitaireAttribute()
    {
        return $this->prix_unitaire - $this->prix_revient;
    }

    /**
     * Marge totale de la ligne
     */
    public function getMargeTotaleAttribute()
    {
        return $this->marge_unitaire * $this->quantite;
    }

    /**
     * Taux de marge (%)
     */
    public function getTauxMargeAttribute()
    {
        if ($this->prix_revient == 0) return 100;
        return ($this->marge_unitaire / $this->prix_revient) * 100;
    }

    public function produit()
    {
        return $this->belongsTo(Produit::class, 'id_produit');
    }

    public function ticket()
    {
        return $this->belongsTo(Ticket::class, 'id_ticket');
    }
}
