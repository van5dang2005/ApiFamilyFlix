<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserContentInteraction extends Model
{
    protected $fillable = [
        'user_id',
        'content_id',
        'in_list',
        'is_liked',
        'is_downloaded',
    ];

    protected $casts = [
        'in_list'      => 'boolean',
        'is_liked'     => 'boolean',
        'is_downloaded' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function content(): BelongsTo
    {
        return $this->belongsTo(Content::class);
    }
}