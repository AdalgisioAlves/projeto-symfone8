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

   public function getClassesProcesso($value = null): array
   {
       return ClassesEnum::cases();
   }
   public function getSituacoes($value = null): array
   {
      return SituacoesEnum::cases();
   }

   public function getProcessosComMovimentacoes($filtro = null): array
    {
        $rs = $this->createQueryBuilder('p')
        ->leftJoin('p.movimentacoes', 'm')
        ->orderBy('m.data_movimentacao', 'ASC')
        ->addSelect('m');  
        if ($filtro) { 
            $rs = $this->applyFiltro($rs, $filtro);
           
        }

        $rs = $rs->getQuery()              
                ->getResult();  
        
         
        return $rs ?? [];
    }

    public function totalProcessosBySituacao(array $filtro = null): array
    {
         
        if($filtro) {

            $rs = $this->createQueryBuilder('p')
            ->select('COUNT(p.situacao) total, p.situacao')
            ->groupBy('p.situacao');
            $rs = $this->applyFiltro($rs, $filtro);

            $rs = $rs->getQuery()
            ->getResult();
        }else{
            $rs = $this->createQueryBuilder('p')
            ->select('COUNT(p.situacao) total, p.situacao')
            ->groupBy('p.situacao')
            ->getQuery()
            ->getResult();
        }
        

        foreach ($rs as $row) {
            $total = $row['total'];               
            $result[$row['situacao']->name] = $total ?? 0;    
            
        }
       return $result ?? [];
    }

    private function applyFiltro($rs, $filtro)
    {
        if ($filtro) {
            foreach ($filtro as $campo => $valor) {
                if (empty($valor) or $valor === '') {
                    continue;
                }
                switch ($campo) {
                    case 'situacao':
                        $rs->andWhere("p.situacao = :situacao")
                        ->setParameter('situacao', $valor);
                    break;
                    case 'parte':
                         $rs->andWhere("p.autor like :parte")
                         ->orWhere("p.reu like :parte")
                        ->setParameter('parte', "%$valor%");
                    break;
                    case 'processo':
                        $rs->andWhere("p.processo = :processo")
                        ->setParameter('processo', $valor);
                    break;
                }
            }
        }
        return $rs;
    }
    public function getParteProcesso($value = null): array
    {
        return $this->createQueryBuilder('p')
            ->select('p.autor, p.reu')
            ->getQuery()
            ->getResult();
    }
}
