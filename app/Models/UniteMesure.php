<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UniteMesure extends Model
{
    use HasFactory;

    protected $table = 'unites_mesure';
    protected $primaryKey = 'id_unite';

    protected $fillable = [
        'libelle',
        'symbole',
    ];

    public function produits()
    {
        return $this->hasMany(Produit::class, 'id_unite');
    }
}
