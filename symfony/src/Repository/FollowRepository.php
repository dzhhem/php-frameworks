<?php

namespace App\Repository;

use App\Entity\Follow;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends FilterableRepository<Follow>
 */
class FollowRepository extends FilterableRepository
{
    protected const FILTERS = [
        'id' => ['id', self::EXACT],
        'follower_id' => ['follower', self::EXACT],
        'following_id' => ['following', self::EXACT],
    ];

    /**
     * @param ManagerRegistry $registry
     */
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Follow::class);
    }
}
