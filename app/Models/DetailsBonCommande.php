<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailsBonCommande extends Model
{
    use HasFactory;

    protected $table = 'details_bon_commande';
    protected $primaryKey = 'id_details_bc';

    protected $fillable = [
        'id_bc',
        'id_produit',
        'quantite_commandee',
        'quantite_recue',
        'prix_unitaire_ht',
        'total_ligne_ht',
    ];

    public function bonCommande()
    {
        return $this->belongsTo(BonCommande::class, 'id_bc');
    }

    public function produit()
    {
        return $this->belongsTo(Produit::class, 'id_produit');
    }
}
