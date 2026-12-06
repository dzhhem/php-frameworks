<?php

namespace App\Repository;

use App\Entity\Post;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends FilterableRepository<Post>
 */
class PostRepository extends FilterableRepository
{
    protected const FILTERS = [
        'id' => ['id', self::EXACT],
        'user_id' => ['user', self::EXACT],
        'title' => ['title', self::PARTIAL],
        'content' => ['content', self::PARTIAL],
        'created_at' => ['createdAt', self::RANGE],
    ];

    /**
     * @param ManagerRegistry $registry
     */
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Post::class);
    }
}
