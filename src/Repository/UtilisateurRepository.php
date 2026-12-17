<?php

namespace App\Repository;

use App\Entity\Utilisateur;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Utilisateur>
 */
class UtilisateurRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Utilisateur::class);
    }


    /**
     * Tri des articles par titre spécifique
     * @return utilisateur[] Returns an array of Articles objects
     */
    public function findByPrenoms(): array
    {
        return $this->createQueryBuilder('a')
            ->select('a')
            ->where('a.noms IS NOT NULL')
            ->andWhere('a.noms = :val')
            ->setParameter('val', 'Georges')
            ->orderBy('a.noms', 'ASC')
            ->getQuery()
            ->getResult();
    }


    /**
     * Tri des articles par titre en ordre croissant
     * @return utilisateur[] Returns an array of Articless objects
     */
    public function findNoms_ASC()
    {
        return $this->createQueryBuilder('a')
            ->select('a')
            ->orderBy('a.noms', 'ASC')
            ->getQuery()
            ->getResult();
    }



//    /**
//     * @return Utilisateur[] Returns an array of Utilisateur objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('u')
//            ->andWhere('u.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('u.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Utilisateur
//    {
//        return $this->createQueryBuilder('u')
//            ->andWhere('u.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }





}
