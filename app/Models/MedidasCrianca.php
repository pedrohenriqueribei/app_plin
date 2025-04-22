<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedidasCrianca extends Model
{
    //
    protected $fillable = [
        'peso',
        'altura',
        'temperatura',
        'idade',
        'dt_medicao'
    ];
}
