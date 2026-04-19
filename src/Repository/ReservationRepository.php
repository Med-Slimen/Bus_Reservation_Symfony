<?php

namespace App\Repository;

use App\Entity\Reservation;
use App\Entity\Trip;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Reservation>
 */
class ReservationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Reservation::class);
    }

    public function findTakenSeats(Trip $trip): array
    {
        $result = $this->createQueryBuilder('r')
            ->select('r.seatNumber')
            ->andWhere('r.trip = :trip')
            ->andWhere('r.status != :cancelled')
            ->setParameter('trip', $trip)
            ->setParameter('cancelled', 'cancelled')
            ->getQuery()
            ->getScalarResult();

        return array_column($result, 'seatNumber');
    }
    public function findUserReservationForTrip(Trip $trip, $user): ?Reservation
{
    return $this->createQueryBuilder('r')
        ->andWhere('r.trip = :trip')
        ->andWhere('r.user = :user')
        ->andWhere('r.status != :cancelled')
        ->setParameter('trip', $trip)
        ->setParameter('user', $user)
        ->setParameter('cancelled', 'cancelled')
        ->getQuery()
        ->getOneOrNullResult();
}
}