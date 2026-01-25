<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailsDemandeAchat extends Model
{
    use HasFactory;

    protected $table = 'details_demande_achat';
    protected $primaryKey = 'id_details_da';

    protected $fillable = [
        'id_da',
        'id_produit',
        'quantite',
    ];

    public function demandeAchat()
    {
        return $this->belongsTo(DemandeAchat::class, 'id_da');
    }

    public function produit()
    {
        return $this->belongsTo(Produit::class, 'id_produit');
    }
}
