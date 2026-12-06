<?php

namespace App\Models;

use App\Models\Concerns\HasQueryFilters;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Follow extends Model
{
    use HasQueryFilters;

    /**
     * @var array<string, string>
     */
    protected array $queryFilters = [
        'id' => 'exact',
        'follower_id' => 'exact',
        'following_id' => 'exact',
    ];

    public $timestamps = false;

    protected $fillable = ['follower_id', 'following_id'];

    /**
     * @return BelongsTo
     */
    public function follower(): BelongsTo
    {
        return $this->belongsTo(User::class, 'follower_id');
    }

    /**
     * @return BelongsTo
     */
    public function following(): BelongsTo
    {
        return $this->belongsTo(User::class, 'following_id');
    }
}
