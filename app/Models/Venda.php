<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Venda extends Model
{
    protected $table = 'venda';

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    public function forma_pagamento(): BelongsTo
    {
        return $this->belongsTo(Forma_pagamento::class);
    }

    public function venda_itens(): HasMany
    {
        return $this->hasMany(Venda_item::class);
    }

    public function contas_receber(): HasMany
    {
        return $this->hasMany(Conta_receber::class);
    }

    protected function casts(): array
    {
        return [
            'data' => 'date',
        ];
    }
}
