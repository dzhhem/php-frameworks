<?php

namespace App\Models;

use App\Models\Concerns\HasQueryFilters;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Post extends Model
{
    use HasQueryFilters;

    /**
     * @var array<string, string>
     */
    protected array $queryFilters = [
        'id' => 'exact',
        'user_id' => 'exact',
        'title' => 'like',
        'content' => 'like',
        'created_at' => 'range',
        'updated_at' => 'range',
    ];

    protected $fillable = ['user_id', 'title', 'content'];

    /**
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasMany
     */
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    /**
     * @return HasMany
     */
    public function likes(): HasMany
    {
        return $this->hasMany(Like::class);
    }
}
