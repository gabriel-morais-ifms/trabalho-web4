<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Forma_pagamento_item extends Model
{
    protected $table = 'forma_pagamento_item';

    public function forma_pagamento(): BelongsTo
    {
        return $this->belongsTo(Forma_pagamento::class);
    }
}
