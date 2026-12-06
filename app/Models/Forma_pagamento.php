<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Forma_pagamento extends Model
{
    protected $table = 'forma_pagamento';

    public function forma_pagamento_itens(): HasMany
    {
        return $this->hasMany(Forma_pagamento_item::class);
    }
}
