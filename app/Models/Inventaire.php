<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventaire extends Model
{
    use HasFactory;

    protected $table = 'inventaires';
    protected $primaryKey = 'id_inventaire';

    protected $fillable = [
        'reference',
        'id_depot',
        'date_inventaire',
        'statut',
        'notes',
    ];

    public function depot()
    {
        return $this->belongsTo(Depot::class, 'id_depot');
    }

    public function details()
    {
        return $this->hasMany(DetailsInventaire::class, 'id_inventaire');
    }
}
