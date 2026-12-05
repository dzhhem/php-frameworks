<?php

namespace App\Repository;

use App\Entity\User;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends FilterableRepository<User>
 */
class UserRepository extends FilterableRepository
{
    protected const FILTERS = [
        'id' => ['id', self::EXACT],
        'name' => ['name', self::PARTIAL],
        'email' => ['email', self::PARTIAL],
        'created_at' => ['createdAt', self::RANGE],
    ];

    /**
     * @param ManagerRegistry $registry
     */
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, User::class);
    }
}
