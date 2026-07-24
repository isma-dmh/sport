<?php

namespace App\Repository;

use App\Entity\Joueur;
use App\Model\SearchData;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Knp\Component\Pager\Pagination\PaginationInterface;
use Knp\Component\Pager\PaginatorInterface;

/**
 * @extends ServiceEntityRepository<Joueur>
 */
class JoueurRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry, private PaginatorInterface $paginatorInterface)
    {
        parent::__construct($registry, Joueur::class);
    }

    public function findJoueurs(int $page): PaginationInterface
    {
        $data = $this->createQueryBuilder("j")
            ->getQuery()
            ->getResult();

        $joueurs = $this->paginatorInterface->paginate($data, $page, 6);

        return $joueurs;
    }

    public function findBySearch(SearchData $searchData): PaginationInterface
    {
        $data = $this->createQueryBuilder("j")
            ->leftJoin("j.user", "u");

        if (!empty($searchData->q)) {
            $data = $data
                ->andWhere(
                    $data->expr()->orX(
                        $data->expr()->like('j.firstname', ':q'),
                        $data->expr()->like('j.lastname', ':q'),
                        $data->expr()->like('u.firstname', ':q'),
                        $data->expr()->like('u.lastname', ':q')
                    )
                )
                ->setParameter("q", "%{$searchData->q}%");
        }

        $data = $data
            ->getQuery()
            ->getResult();

        $joueurs = $this->paginatorInterface->paginate($data, $searchData->page, 6);

        return  $joueurs;
    }


    //    /**
    //     * @return Joueur[] Returns an array of Joueur objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('j')
    //            ->andWhere('j.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('j.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Joueur
    //    {
    //        return $this->createQueryBuilder('j')
    //            ->andWhere('j.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
