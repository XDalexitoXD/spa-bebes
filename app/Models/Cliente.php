<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Cliente extends Model
{
    protected $table = 'clientes';

    protected $fillable = ['persona_id'];

    public function persona(): BelongsTo
    {
        return $this->belongsTo(Persona::class);
    }

    public function hijos(): BelongsToMany
    {
        return $this->belongsToMany(Hijo::class, 'cliente_hijo')
                    ->withPivot('relacion')
                    ->withTimestamps();
    }
}
