<?php

namespace App\Models;

use App\Models\Concerns\HasQueryFilters;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Comment extends Model
{
    use HasQueryFilters;

    /**
     * @var array<string, string>
     */
    protected array $queryFilters = [
        'id' => 'exact',
        'user_id' => 'exact',
        'post_id' => 'exact',
        'content' => 'like',
        'created_at' => 'range',
        'updated_at' => 'range',
    ];

    protected $fillable = ['user_id', 'post_id', 'content'];

    /**
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo
     */
    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }
}
