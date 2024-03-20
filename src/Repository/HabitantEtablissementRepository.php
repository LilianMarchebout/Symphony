<?php

namespace App\Repository;

use App\Entity\HabitantEtablissement;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<HabitantEtablissement>
 *
 * @method HabitantEtablissement|null find($id, $lockMode = null, $lockVersion = null)
 * @method HabitantEtablissement|null findOneBy(array $criteria, array $orderBy = null)
 * @method HabitantEtablissement[]    findAll()
 * @method HabitantEtablissement[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class HabitantEtablissementRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, HabitantEtablissement::class);
    }

//    /**
//     * @return HabitantEtablissement[] Returns an array of HabitantEtablissement objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('h')
//            ->andWhere('h.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('h.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?HabitantEtablissement
//    {
//        return $this->createQueryBuilder('h')
//            ->andWhere('h.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
