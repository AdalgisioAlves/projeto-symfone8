<?php

namespace App\Traits;

trait TraitUtils
{
    
    private function applyFiltro($rs, $filtro)
    {
        if ($filtro) {
            foreach ($filtro as $campo => $valor) {
                if (empty($valor) or $valor === '') {
                    continue;
                }
                switch ($campo) {
                    case 'situacao':                                                   
                        $rs->where("p.situacao = :situacao")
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
                    case 'favorito':
                       
                        $rs->andWhere("fav.usuario = :usuario")
                        ->setParameter('usuario', $filtro['usuario']);
                    break;
                }
            }
        }
        return $rs;
    }
}
