<?php

namespace App\Repository;

use App\Entity\ExportReport;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class ExportReportRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ExportReport::class);
    }

    public function findByFilters(?string $locale, ?\DateTimeInterface $from, ?\DateTimeInterface $to): array
    {
        $qb = $this->createQueryBuilder('r')
            ->orderBy('r.exportedAt', 'DESC');

        if ($locale) {
            $qb->andWhere('r.localeName = :locale')
               ->setParameter('locale', $locale);
        }
        if ($from) {
            $qb->andWhere('r.exportedAt >= :from')
               ->setParameter('from', $from);
        }
        if ($to) {
            $qb->andWhere('r.exportedAt <= :to')
               ->setParameter('to', $to);
        }

        return $qb->getQuery()->getResult();
    }

    public function findDistinctLocales(): array
    {
        $conn = $this->getEntityManager()->getConnection();
        $sql = 'SELECT DISTINCT locale_name FROM export_reports ORDER BY locale_name';
        $stmt = $conn->executeQuery($sql);
        return array_column($stmt->fetchAllAssociative(), 'locale_name');
    }
}
