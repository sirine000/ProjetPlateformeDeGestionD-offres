<?php

namespace App\Repository;

use App\Entity\Offre;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Tools\Pagination\Paginator;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Offre>
 */
class OffreRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Offre::class);
    }

  

    public function findByFilters(?string $poste, ?float $salaireMin, ?float $salaireMax, ?string $pays, int $page = 1, int $limit = 10): Paginator
    {
        $qb = $this->createQueryBuilder('o');

        if ($poste) {
            $qb->andWhere('o.nomOffre LIKE :poste')
               ->setParameter('poste', '%' . $poste . '%');
        }

        if ($salaireMin !== null) {
            $qb->andWhere('o.renumeration >= :salaireMin')
               ->setParameter('salaireMin', $salaireMin);
        }

        if ($salaireMax !== null) {
            $qb->andWhere('o.renumeration <= :salaireMax')
               ->setParameter('salaireMax', $salaireMax);
        }

        if ($pays) {
            $qb->andWhere('o.adresse LIKE :pays')
               ->setParameter('pays', '%' . $pays . '%');
        }

        $qb->setFirstResult(($page - 1) * $limit)
           ->setMaxResults($limit);

        return new Paginator($qb->getQuery(), true);
    }

//    /**
//     * @return Offre[] Returns an array of Offre objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('o')
//            ->andWhere('o.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('o.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Offre
//    {
//        return $this->createQueryBuilder('o')
//            ->andWhere('o.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
