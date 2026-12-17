<?php

namespace App\Repository;

use App\Entity\Utilisateur;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Utilisateur>
 *
 * @method Utilisateur|null find($id, $lockMode = null, $lockVersion = null)
 * @method Utilisateur|null findOneBy(array $criteria, array $orderBy = null)
 * @method Utilisateur[]    findAll()
 * @method Utilisateur[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */


class UtilisateurRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Utilisateur::class);
    }


    /**
    * rechercher les utilisateurs par nom
    * @return Utilisateur[] Returns an array of Utilisateur objects
     */
    public function findByPrenoms(): array
    {
        return $this->createQueryBuilder('u')   // Création d'un QueryBuilder pour l'entité Utilisateur
            ->select('u')                       // Sélection de l'entité Utilisateur
            ->where('u.noms IS NOT NULL')       // Critère de recherche
            ->andWhere('u.noms = :val')         // Critère de recherche
            ->setParameter('val', 'Pichon')     // Valeur du paramètre
            ->orderBy('u.noms', 'ASC')          // Ordre de tri
            ->getQuery()                        // Récupération de la requête
            ->getResult();                      // Exécution de la requête et récupération des résultats
    }
    

    /**
     * Afficher les utilisers par nom /
     * @return Utilisateur[] Returns an array of Utilisateur objects
     */
    public function findNoms_ASC(){
    
        return $this->createQueryBuilder('u')
            ->select('u')
            ->orderBy('u.noms', 'ASC')
            ->getQuery()
            ->getResult();    
    }
    


    
    /**
     * Afficher les utilisers par nom /
     * @return Utilisateur[] Returns an array of Utilisateur objects
     */
    public function findPrenoms_ASC(){
    
        return $this->createQueryBuilder('u')
            ->select('u')
            ->orderBy('u.prenoms', 'ASC')
            ->getQuery()
            ->getResult();    
    }

        /**
     * Afficher les utilisers par Age ASC/
     * @return Utilisateur[] Returns an array of Utilisateur objects
     */
    public function findAge_ASC(){
    
        return $this->createQueryBuilder('u')
            ->select('u')
            ->orderBy('u.datenaissance', 'ASC')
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
