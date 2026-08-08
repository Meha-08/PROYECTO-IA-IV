<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductContact extends Model
{
    use HasFactory;

    protected $table = 'contactos';

    protected $fillable = [
        'product_id',
        'phone',
        'whatsapp',
        'contact_name',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
