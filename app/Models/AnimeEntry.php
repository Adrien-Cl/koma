<?php

namespace App\Models;

use App\Enums\AnimeStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'mal_id', 'status', 'score', 'episodes_watched'])]
class AnimeEntry extends Model
{
    protected function casts(): array
    {
        return [
            'mal_id' => 'integer',
            'status' => AnimeStatus::class,
            'score' => 'integer',
            'episodes_watched' => 'integer',
        ];
    }

    /** The user who owns this list entry. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
