<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BonCommande extends Model
{
    use HasFactory;

    protected $table = 'bons_commande';
    protected $primaryKey = 'id_bc';

    protected $fillable = [
        'reference',
        'id_fournisseur',
        'id_da',
        'date_commande',
        'statut',
        'total_ht',
        'total_tva',
        'total_ttc',
        'notes',
    ];

    public function fournisseur()
    {
        return $this->belongsTo(Fournisseur::class, 'id_fournisseur');
    }

    public function demandeAchat()
    {
        return $this->belongsTo(DemandeAchat::class, 'id_da');
    }

    public function details()
    {
        return $this->hasMany(DetailsBonCommande::class, 'id_bc');
    }
}
