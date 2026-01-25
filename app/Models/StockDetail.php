<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockDetail extends Model
{
    use HasFactory;

    protected $table = 'stock_details';
    protected $primaryKey = 'id_stock_detail';

    protected $fillable = [
        'id_produit',
        'id_depot',
        'numero_lot',
        'date_peremption',
        'emplacement',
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
