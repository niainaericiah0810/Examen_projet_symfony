<?php

namespace App\Repository;

use App\Entity\Etudiant;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Etudiant>
 */
class EtudiantRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Etudiant::class);
    }

    /**
     * Recherche un étudiant par nom, prénom ou email.
     *
     * @return Etudiant[]
     */
    public function search(?string $terme): array
    {
        $qb = $this->createQueryBuilder('e')
            ->orderBy('e.nom', 'ASC');

        if ($terme) {
            $qb->andWhere('e.nom LIKE :terme OR e.prenom LIKE :terme OR e.email LIKE :terme')
                ->setParameter('terme', '%' . $terme . '%');
        }

        return $qb->getQuery()->getResult();
    }
}
