<?php

namespace App\Repository;

use App\Entity\Product;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class ProductRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Product::class);
    }

    /**
     * Retourne les produits filtrés par catégorie et prix minimum
     */
public function findByFilters(?string $category, ?string $minPrice): array
{
    $qb = $this->createQueryBuilder('p');

    if ($category) {
        $qb->andWhere('p.category LIKE :category')
           ->setParameter('category', "%$category%");
    }

    if ($minPrice !== null && $minPrice !== '') {
        $qb->andWhere('p.price >= :minPrice')
           ->setParameter('minPrice', (float)$minPrice);
    }

    return $qb->getQuery()->getResult();
}

}
