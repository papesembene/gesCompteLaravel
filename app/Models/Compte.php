<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Compte extends Model
{
    use HasFactory;

     protected $fillable = [
        'client_id',
        'numero_compte',
        'type',
        'statut',
        'solde',
    ];

    public function  customer():BelongsTo 
    {
        return $this->belongsTo(Customer::class);
    }

    public static function setNumero():string
    {
       do 
       {
            $numero = 'CPT' . strtoupper(Str::random(8));
        } while (self::where('numero_compte', $numero)->exists());

        return $numero;
    }

}
