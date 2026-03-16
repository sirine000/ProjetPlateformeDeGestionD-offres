<?php
// src/Repository/MeetingRepository.php

namespace App\Repository;

use App\Entity\Meeting;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class MeetingRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Meeting::class);
    }

    public function findUpcomingByUser(User $user): array
    {
        return $this->createQueryBuilder('m')
            ->where('m.startTime >= :now')
            ->andWhere('m.candidat = :user OR m.recruteur = :user')
            ->andWhere('m.status IN (:statuses)')
            ->setParameter('now', new \DateTime())
            ->setParameter('user', $user)
            ->setParameter('statuses', ['planned', 'confirmed'])
            ->orderBy('m.startTime', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findByOffreAndCandidat(int $offreId, User $candidat): array
    {
        return $this->createQueryBuilder('m')
            ->where('m.offre = :offreId')
            ->andWhere('m.candidat = :candidat')
            ->setParameter('offreId', $offreId)
            ->setParameter('candidat', $candidat)
            ->orderBy('m.startTime', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findAvailableSlots(\DateTime $date, User $recruteur): array
    {
        $startOfDay = clone $date;
        $startOfDay->setTime(0, 0, 0);
        
        $endOfDay = clone $date;
        $endOfDay->setTime(23, 59, 59);

        return $this->createQueryBuilder('m')
            ->where('m.recruteur = :recruteur')
            ->andWhere('m.startTime BETWEEN :start AND :end')
            ->andWhere('m.status IN (:statuses)')
            ->setParameter('recruteur', $recruteur)
            ->setParameter('start', $startOfDay)
            ->setParameter('end', $endOfDay)
            ->setParameter('statuses', ['planned', 'confirmed'])
            ->getQuery()
            ->getResult();
    }
}