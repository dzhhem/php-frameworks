<?php

namespace App\Repository;

use App\Entity\Comment;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends FilterableRepository<Comment>
 */
class CommentRepository extends FilterableRepository
{
    protected const FILTERS = [
        'id' => ['id', self::EXACT],
        'user_id' => ['user', self::EXACT],
        'post_id' => ['post', self::EXACT],
        'content' => ['content', self::PARTIAL],
        'created_at' => ['createdAt', self::RANGE],
    ];

    /**
     * @param ManagerRegistry $registry
     */
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Comment::class);
    }
}
