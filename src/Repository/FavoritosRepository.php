<?php

namespace App\Repository;

use App\Entity\Favoritos;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Favoritos>
 */
class FavoritosRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Favoritos::class);
    }

   public function getFavoritosByUsuario(string $usuario): array
   {
        $result = $this->createQueryBuilder('f')
           ->andWhere('f.usuario = :usuario')
           ->setParameter('usuario', $usuario)
           ->getQuery()
           ->getResult()
       ;
       $favoritosIds = [];
       foreach ($result as $favorito) {
            $favoritosIds[] = $favorito->getProcessoId();
       }

       return $favoritosIds;
   } 

   //salvar favorito
   public function save(array $favorito): array
   {
        $novoFavorito = $this->findOneBy([
            'processo_id' => $favorito['processo'],
            'usuario' => $favorito['usuario']
        ]);
        if (!$novoFavorito) {
            $novoFavorito = new Favoritos();
        }
        $novoFavorito->setUsuario($favorito['usuario']);
        $novoFavorito->setProcessoId($favorito['processo']);

        $em = $this->getEntityManager();
        $em->persist($novoFavorito);
        $em->flush();
        
       return $this->getFavoritosByUsuario($novoFavorito->getUsuario());
   }
   //remover favorito
   public function remove(array $favorito): array
   {
        $em = $this->getEntityManager();
        $favoritoEntity = $em->getRepository(Favoritos::class)->findOneBy([
            'processo_id' => $favorito['processo'],
            'usuario' => $favorito['usuario']
        ]);

        if ($favoritoEntity) {
            $em->remove($favoritoEntity);
            $em->flush();
        }

       return $this->getFavoritosByUsuario($favorito['usuario']);
   }
}
