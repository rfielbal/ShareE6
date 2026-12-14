<?php

namespace App\Repository;

use App\Entity\Fichier;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Fichier>
 */
class FichierRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Fichier::class);
    }

    public function trouverParProprietaire(?User $user = null): array
    {
        $qb = $this->createQueryBuilder('f')
            ->join('f.user', 'u')->addSelect('u')
            ->leftJoin('f.scategories', 's')->addSelect('s')
            ->leftJoin('s.categorie', 'c')->addSelect('c')
            ->orderBy('f.dateEnvoi', 'DESC')
            ->addOrderBy('f.id', 'DESC');

        // Le contrôleur passe null pour afficher à l'administrateur les fichiers de tous les membres.
        if ($user !== null) {
            $qb->andWhere('f.user = :user')->setParameter('user', $user);
        }

        return $qb->getQuery()->getResult();
    }

    public function trouverPartagesAvec(User $membre): array
    {
        return $this->createQueryBuilder('f')
            ->join('f.user', 'u')->addSelect('u')
            ->where(':membre MEMBER OF f.destinataires')
            ->andWhere(':membre MEMBER OF u.accepter')
            ->setParameter('membre', $membre)
            ->orderBy('f.dateEnvoi', 'DESC')
            ->getQuery()->getResult();
    }

    // Une nouvelle invitation ne doit pas rétablir les anciens partages.
    public function retirerPartagesEntre(User $membre, User $ami): void
    {
        $fichiers = $this->createQueryBuilder('f')
            ->where('f.user = :membre AND :ami MEMBER OF f.destinataires')
            ->orWhere('f.user = :ami AND :membre MEMBER OF f.destinataires')
            ->setParameter('membre', $membre)
            ->setParameter('ami', $ami)
            ->getQuery()->getResult();

        foreach ($fichiers as $fichier) {
            $destinataire = $fichier->getUser() === $membre ? $ami : $membre;
            $fichier->getDestinataires()->removeElement($destinataire);
        }
    }
}
