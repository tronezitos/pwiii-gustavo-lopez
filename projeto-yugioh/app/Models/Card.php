<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Card extends Model
{
    protected $fillable = ['external_id', 'name', 'image_url', 'description', 'category', 'card_type', 'monster_type', 'race', 'attribute', 'level', 'atk', 'def', 'release_date', 'source', 'source_url', 'source_updated_at'];

    protected function casts(): array
    {
        return ['release_date' => 'date', 'source_updated_at' => 'datetime'];
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        return $query->when($term, fn (Builder $query) => $query->where('name', 'like', '%'.addcslashes($term, '%_\\').'%'));
    }
}
