<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DemandeAchat extends Model
{
    use HasFactory;

    protected $table = 'demandes_achat';
    protected $primaryKey = 'id_da';

    protected $fillable = [
        'reference',
        'id_demandeur',
        'date_demande',
        'statut',
        'notes',
    ];

    public function demandeur()
    {
        return $this->belongsTo(User::class, 'id_demandeur', 'id_users');
    }

    public function details()
    {
        return $this->hasMany(DetailsDemandeAchat::class, 'id_da');
    }

    public function bonsCommande()
    {
        return $this->hasMany(BonCommande::class, 'id_da');
    }
}
