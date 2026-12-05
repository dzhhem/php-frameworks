<?php

namespace App\Repository;

use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;

/**
 * @template T of object
 * @extends ServiceEntityRepository<T>
 */
abstract class FilterableRepository extends ServiceEntityRepository
{
    public const EXACT = 'exact';
    public const PARTIAL = 'partial';
    public const RANGE = 'range';

    public const DEFAULT_PAGE = 1;
    public const DEFAULT_ITEMS_PER_PAGE = 10;

    /**
     * Query param => [entity field, filter type]
     */
    protected const FILTERS = [];

    /**
     * @param array $query
     * @return array
     */
    public function findByQuery(array $query = []): array
    {
        $queryBuilder = $this->createQueryBuilder('entity')->orderBy('entity.id', 'ASC');

        $this->applyFilters($queryBuilder, $query);
        $this->applyPagination($queryBuilder, $query);

        return $queryBuilder->getQuery()->getResult();
    }

    /**
     * @param QueryBuilder $queryBuilder
     * @param array $query
     * @return void
     */
    protected function applyFilters(QueryBuilder $queryBuilder, array $query): void
    {
        foreach (static::FILTERS as $param => [$field, $type]) {
            if (!isset($query[$param]) || $query[$param] === '') {
                continue;
            }

            $value = $query[$param];
            $column = 'entity.' . $field;

            switch ($type) {
                case self::EXACT:
                    if (!is_array($value)) {
                        $queryBuilder->andWhere("$column = :$param")->setParameter($param, $value);
                    }
                    break;

                case self::PARTIAL:
                    if (!is_array($value)) {
                        $queryBuilder->andWhere("$column LIKE :$param")->setParameter($param, '%' . $value . '%');
                    }
                    break;

                case self::RANGE:
                    if (!is_array($value)) {
                        break;
                    }
                    if (isset($value['gte']) && $value['gte'] !== '') {
                        $queryBuilder->andWhere("$column >= :{$param}_from")->setParameter($param . '_from', $value['gte']);
                    }
                    if (isset($value['lte']) && $value['lte'] !== '') {
                        $queryBuilder->andWhere("$column <= :{$param}_to")->setParameter($param . '_to', $value['lte']);
                    }
                    break;
            }
        }
    }

    /**
     * @param QueryBuilder $queryBuilder
     * @param array $query
     * @return void
     */
    protected function applyPagination(QueryBuilder $queryBuilder, array $query): void
    {
        $page = max(1, (int) ($query['page'] ?? self::DEFAULT_PAGE));
        $itemsPerPage = max(1, (int) ($query['itemsPerPage'] ?? self::DEFAULT_ITEMS_PER_PAGE));

        $queryBuilder
            ->setFirstResult(($page - 1) * $itemsPerPage)
            ->setMaxResults($itemsPerPage);
    }
}
