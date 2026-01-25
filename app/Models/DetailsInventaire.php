<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailsInventaire extends Model
{
    use HasFactory;

    protected $table = 'details_inventaire';
    protected $primaryKey = 'id_details_inventaire';

    protected $fillable = [
        'id_inventaire',
        'id_produit',
        'stock_theorique',
        'stock_reel',
        'ecart',
    ];

    public function inventaire()
    {
        return $this->belongsTo(Inventaire::class, 'id_inventaire');
    }

    public function produit()
    {
        return $this->belongsTo(Produit::class, 'id_produit');
    }
}
