<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Taxe extends Model
{
    use HasFactory;

    protected $table = 'taxes';
    protected $primaryKey = 'id_taxe';

    protected $fillable = [
        'nom',
        'taux',
        'actif',
    ];

    public function produits()
    {
        return $this->hasMany(Produit::class, 'id_taxe');
    }
}
