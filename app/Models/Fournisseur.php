<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fournisseur extends Model
{
    use HasFactory;

    protected $table = 'fournisseurs';
    protected $primaryKey = 'id_fournisseur';

    protected $fillable = [
        'nom',
        'email',
        'telephone',
        'adresse',
        'ville',
        'pays',
        'nif',
        'stat',
        'notes',
        'actif',
    ];

    public function bonsCommande()
    {
        return $this->hasMany(BonCommande::class, 'id_fournisseur');
    }
}
