<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Compra extends Model
{
    protected $table = 'compra';

    public function fornecedor(): BelongsTo
    {
        return $this->belongsTo(Fornecedor::class);
    }

    public function forma_pagamento(): BelongsTo
    {
        return $this->belongsTo(Forma_pagamento::class);
    }

    public function compra_itens(): HasMany
    {
        return $this->hasMany(Compra_item::class);
    }

    public function contas_pagar(): HasMany
    {
        return $this->hasMany(Conta_pagar::class);
    }

    protected function casts(): array
    {
        return [
            'data' => 'date',
        ];
    }
}
