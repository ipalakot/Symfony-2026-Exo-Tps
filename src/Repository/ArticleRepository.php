<?php

namespace App\Repository;

use App\Entity\Article;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Article>
 * @method Article|null find($id, $lockMode = null, $lockVersion = null)
 * @method Article|null findOneBy(array $criteria, array $orderBy = null)
 *  * 
 * @method Article[]    findAll()
 * @method Article[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */

class ArticleRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Article::class);
    }

    /*****************************************************************************
     * FONCTIONS DE TRI DES ARTICLES
     * ***************************************************************************
     * */


    /**
     * Tri des articles par titre spécifique
     * @return articles[] Returns an array of Articles objects
     */
    public function findByTitle(): array
    {
        return $this->createQueryBuilder('a')
            ->select('a')
            ->where('a.titre IS NOT NULL')
            ->orderBy('a.titre', 'ASC')
            ->getQuery()
            ->getResult();
    }


    /**
     * Tri des Articles parCategorie ASC
     * @return articles[] Returns an array of Articless objects
     */
    public function findTriecategorie_ASC()
    {
        return $this->createQueryBuilder('a')   // Création d'un QueryBuilder pour l'entité Article 
            ->join('a.categorie', 'c')          // Jointure avec l'entité Categorie
            ->addSelect('c')                    // Sélection de l'entité Categorie      
            ->orderBy('c.intitule', 'ASC')      // Ordre de tri par intitule de la catégorie
            ->getQuery()                        // Récupération de la requête
            ->getResult();                      // Exécution de la requête et récupération des résultats                   
    }


//    /**
//     * @return Article[] Returns an array of Article objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('a')
//            ->andWhere('a.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('a.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Article
//    {
//        return $this->createQueryBuilder('a')
//            ->andWhere('a.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }




}
