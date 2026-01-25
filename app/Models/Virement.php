<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Virement extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_virement';
    protected $fillable = ['reference', 'id_depot_depart', 'id_depot_arrivee', 'date_virement', 'statut', 'notes'];

    public function depotDepart()
    {
        return $this->belongsTo(Depot::class, 'id_depot_depart');
    }

    public function depotArrivee()
    {
        return $this->belongsTo(Depot::class, 'id_depot_arrivee');
    }

    public function details()
    {
        return $this->hasMany(DetailsVirement::class, 'id_virement');
    }
}
