<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\ProcessosRepository;
use Symfony\Component\HttpFoundation\Request;
use App\Repository\FavoritosRepository;

final class ProcessosController extends AbstractController
{
    #[Route('/', name: 'index_processos')]
    public function index(ProcessosRepository $processosRepository, FavoritosRepository $favoritosRepository): Response
    {
        // dd($favoritosRepository->getFavoritosByUsuario('Admin Admin'));
        return $this->render('processos/index.html.twig', [
            'controller_name' => 'ProcessosController',
            'processos' => $processosRepository->getProcessosComMovimentacoes(),
            'classes_processo' => $processosRepository->getClassesProcesso(),
            'situacoes' => $processosRepository->getSituacoes(),
            'total_processos' => $processosRepository->totalProcessosBySituacao(),
            'favoritos' => $favoritosRepository->getFavoritosByUsuario('Admin Admin')
        ]);
    }

    #[Route('/busca-processos-filtrado', name: 'busca_processos_filtrado', methods: ['POST'])]
    public function buscaProcessosFiltrado(ProcessosRepository $processosRepository, FavoritosRepository $favoritosRepository, Request $request): Response
    {
        $data = $request->request->all();

        $filtro = [
            'situacao' => $data['situacao'] ?? '',
            'processo' => $data['processo'] ?? '',
            'parte' => $data['parte'] ?? '',
            'order' => $data['order'] ?? ''
        ];

        return $this->render('processos/index.html.twig', [
            'controller_name' => 'ProcessosController',
            'processos' => $processosRepository->getProcessosComMovimentacoes($filtro),
            'classes_processo' => $processosRepository->getClassesProcesso(),
            'situacoes' => $processosRepository->getSituacoes(),
            'total_processos' => $processosRepository->totalProcessosBySituacao($filtro),
            'favoritos' => $favoritosRepository->getFavoritosByUsuario('Admin Admin')
        ]);
    }

    /**
     *Busca movimentos dos processos pelo id do processo
     */
    #[Route('/movimentacoes/{id}', name: 'movimentacoes_processo', methods: ['GET'])]
    public function getMovimentacoesProcesso(int $id, ProcessosRepository $processosRepository): Response
    {
        $processo = $processosRepository->find($id);

        if (!$processo) {
            return $this->json(['error' => 'Processo não encontrado'], 404);
        }
        $movimentacoes = [];

        foreach ($processo->getMovimentacoes() as $movimentacao) {
            $movimentacoes[] = [
                'id' => $movimentacao->getId(),
                'data' => $movimentacao->getDataMovimentacao(),
                'titulo' => $movimentacao->getTitulo(),
                'descricao' => $movimentacao->getDescricao(),
            ];
        }
        return $this->json(['movimentacoes' => $movimentacoes, 
            'processo' => [
            'numero' => $processo->getProcesso(),
            'situacao' => $processo->getSituacao(),
            'parte' => $processo->getReu() . ' / ' . $processo->getAutor(),
            'classe' => $processo->getClasse(),
            'data_distribuicao' => $processo->getDataInicio()?? '',
        ]]);
    }
}
