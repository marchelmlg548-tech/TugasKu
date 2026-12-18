<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    protected $fillable = [
        'user_id',
        'judul',
        'deskripsi',
        'prioritas',
        'tenggat',
        'selesai',
    ];

    protected function casts(): array
    {
        return [
            'tenggat' => 'date',
            'selesai' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
