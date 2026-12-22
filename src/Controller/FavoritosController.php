<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request; 
use App\Repository\FavoritosRepository;
use Symfony\Component\HttpFoundation\JsonResponse;

final class FavoritosController extends AbstractController
{
    #[Route('/favoritos', name: 'app_favoritos')]
    public function index(): Response
    {
        return $this->render('favoritos/index.html.twig', [
            'controller_name' => 'FavoritosController',
        ]);
    }

     //Salvar favorito, recebe o id do processo que será marcado como favorito e usuário logado (se aplicável)
    #[Route('/salvar-favorito', name: 'salvar_favorito', methods: ['POST'])]
    public function salvarFavorito(Request $request, FavoritosRepository $favoritosRepository): Response
    {
        $data = json_decode($request->getContent(), true);
         
        $favoritoId = $data['favoritoId'];
        $usuario = $data['usuario'];

        $salvar = $favoritosRepository->save(['processo' => $favoritoId, 'usuario' => $usuario]);
        
        if ($salvar) {
            return new JsonResponse(['success' => true, 'message' => 'Favorito salvo com sucesso']);
        }
        return new JsonResponse(['error' => 'Erro ao salvar favorito'], 500);
    }

    /*
    Metodo para remover favorito
    */
    #[Route('/remover-favorito', name: 'remover_favorito', methods: ['POST'])]
    public function removerFavorito(Request $request, FavoritosRepository $favoritosRepository): Response
    {
        $data = json_decode($request->getContent(), true);
        $favoritoId = $data['favoritoId'];
        $usuario = $data['usuario'];

        $remover = $favoritosRepository->remove(['processo' => $favoritoId, 'usuario' => $usuario]);

        if ($remover) {
            return new JsonResponse(['success' => true, 'message' => 'Favorito removido com sucesso']);
        }
        return new JsonResponse([ 'message' => 'Erro ao remover favorito'], 500);
    }
}
