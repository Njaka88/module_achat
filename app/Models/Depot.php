<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Depot extends Model
{
    use HasFactory;

    protected $table = 'depots';
    protected $primaryKey = 'id_depot';

    protected $fillable = [
        'nom',
        'adresse',
        'ville',
        'principal',
        'actif',
    ];

    public function stockDepots()
    {
        return $this->hasMany(StockDepot::class, 'id_depot');
    }
}
