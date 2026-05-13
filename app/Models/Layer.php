<?php

namespace App\Models;

use Database\Factories\LayerFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Layer extends Model
{
    use HasFactory;

    protected $table = 'clt_layers';
    protected $fillable = ['layup_id', 'layer_order', 'thickness', 'width', 'angle'];
    protected $casts = [
        'thickness' => 'decimal:2',
        'width' => 'decimal:2',
        'angle' => 'decimal:2',
    ];

    protected static function newFactory()
    {
        return LayerFactory::new();
    }

    public function layup(): BelongsTo
    {
        return $this->belongsTo(Layup::class);
    }
}
