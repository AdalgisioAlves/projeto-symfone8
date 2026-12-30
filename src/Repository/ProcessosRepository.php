<?php

namespace App\Repository;

use App\Entity\Processos;
use App\Enum\ClassesEnum;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Enum\SituacoesEnum;
use App\Traits\TraitUtils;
use App\Entity\Favoritos;

/**
 * @extends ServiceEntityRepository<Processos>
 */
class ProcessosRepository extends ServiceEntityRepository
{
    use TraitUtils;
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

    /**
     * Retorna todos os processos com suas movimentações
     * Aplica filtros opcionais fornecidos no array $filtro
     */  
    public function getProcessosComMovimentacoes($filtro = null): array
    {
        $rs = $this->createQueryBuilder('p')
            ->leftJoin('p.movimentacoes', 'm');
        if (! empty($filtro['favorito'])) {
            $rs->innerJoin(
                Favoritos::class,
                'fav',
                'WITH',
                'fav.processo_id = p.id'
            );
        }
        if ($filtro['order'] ?? false) {
            if ($filtro['order'] == 'novo') {
                $rs->orderBy('m.data_movimentacao', 'DESC');
            } elseif ($filtro['order'] == 'antigo') {
                $rs->orderBy('m.data_movimentacao', 'ASC');
            } elseif ($filtro['order'] == 'number') {
                $rs->orderBy('p.processo', 'ASC');
            }
        }else{
            $rs->orderBy('m.data_movimentacao', 'DESC')
                ->addSelect('m');
        }
        if ($filtro) {
            $rs = $this->applyFiltro($rs, $filtro);
        }
        // dd($rs->getQuery()->getSQL());
        $rs = $rs->getQuery()
            ->getResult();

        return $rs ?? [];
    }

    /**
     * Retorna o total de processos agrupados por situação
     */
    public function totalProcessosBySituacao(array $filtro = null): array
    {

        if ($filtro) {

            $rs = $this->createQueryBuilder('p')
                ->select(' COUNT(p.situacao) total, p.situacao');
            if (! empty($filtro['favorito'])) {
                $rs->innerJoin(
                    Favoritos::class,
                    'fav',
                    'WITH',
                    'fav.processo_id = p.id'
                );
            }
            $rs->groupBy('p.situacao');
            $rs = $this->applyFiltro($rs, $filtro);
            $rs = $rs->getQuery()
                ->getResult();
        } else {
            $rs = $this->createQueryBuilder('p')
                ->select('COUNT(p.situacao) total, p.situacao')
                ->groupBy('p.situacao')
                ->getQuery()
                ->getResult();
        }

        $situacoes = ['AGUARDANDO_ATO','BAIXADO','EM_ANDAMENTO'];

      
        foreach ($rs as $row) {
            $result[$row['situacao']->name] = $row['total'];
        }

        foreach ($situacoes as $key => $value) {
                if(empty($result[$value]) ){
                    $result[$value] = 0;
                }                
            
        }

     
        return $result ?? [];
    }

    public function getParteProcesso($value = null): array
    {
        return $this->createQueryBuilder('p')
            ->select('p.autor, p.reu')
            ->getQuery()
            ->getResult();
    }


    /** 
     * Retorna todos os processos filtrados de acordo com os critérios fornecidos
     * Recebe um suário e retorna os processos filtrados de acordo com os critérios fornecidos
     * 
     */
    public function getProcessosFiltrados($filtro = null): array
    {
        $rs = $this->createQueryBuilder('p');
        if ($filtro) {
            $rs = $this->applyFiltro($rs, $filtro);
        }
        $rs = $rs->getQuery()
            ->getResult();
        return $rs ?? [];
    }

    public function getFavoritoById(int $processoId ): bool
    {
        $favorito = $this->getEntityManager()->getRepository(Favoritos::class)
            ->findOneBy(['processo_id' => $processoId]);
        return $favorito !== null;
    }
}
