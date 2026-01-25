<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailsVirement extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_details_virement';
    protected $fillable = ['id_virement', 'id_produit', 'quantite'];

    public function virement()
    {
        return $this->belongsTo(Virement::class, 'id_virement');
    }

    public function produit()
    {
        return $this->belongsTo(Produit::class, 'id_produit');
    }
}
