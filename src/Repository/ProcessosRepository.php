<?php

namespace App\Repository;

use App\Entity\Processos;
use App\Enum\ClassesEnum;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Enum\SituacoesEnum;
/**
 * @extends ServiceEntityRepository<Processos>
 */
class ProcessosRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Processos::class);
    }
    // //Função que retorna os prcessos e suas movimentações
    // public function getProcessosComMovimentacoes(): array
    // {
    //     $entityManager = $this->getEntityManager();
    //     $query = $entityManager->createQuery(
    //         'SELECT m, p
    //         FROM App\Entity\Processos p
    //         LEFT JOIN Movimentacoes m WITH m.processo_id = p.id'
    //     );

    //     $resultado = $query->getResult();
    //     return $resultado;  

    // }


   public function getClassesProcesso($value = null): array
   {
       return ClassesEnum::cases();
   }
   public function getSituacoes($value = null): array
   {
      // Chama a função getTiposSituacao da entidade Processos
      return SituacoesEnum::cases();
   }

   public function getProcessosComMovimentacoes(): array
    {
        return $this->createQueryBuilder('p')
            ->leftJoin('p.movimentacoes', 'm')
            ->orderBy('m.data_movimentacao', 'ASC')
            ->addSelect('m')
            ->getQuery()           
            ->getResult();
    }
}
