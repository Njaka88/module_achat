<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockDepot extends Model
{
    use HasFactory;

    protected $table = 'stock_depots';
    protected $primaryKey = 'id_stock_depot';

    protected $fillable = [
        'id_produit',
        'id_depot',
        'quantite',
    ];

    public function produit()
    {
        return $this->belongsTo(Produit::class, 'id_produit');
    }

    public function depot()
    {
        return $this->belongsTo(Depot::class, 'id_depot');
    }
}
