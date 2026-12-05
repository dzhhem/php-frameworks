<?php

namespace App\Repository;

use App\Entity\Like;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends FilterableRepository<Like>
 */
class LikeRepository extends FilterableRepository
{
    protected const FILTERS = [
        'id' => ['id', self::EXACT],
        'user_id' => ['user', self::EXACT],
        'post_id' => ['post', self::EXACT],
    ];

    /**
     * @param ManagerRegistry $registry
     */
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Like::class);
    }
}
