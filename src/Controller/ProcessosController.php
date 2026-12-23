<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\ProcessosRepository;
use Symfony\Component\HttpFoundation\Request;
use App\Repository\FavoritosRepository;
use Symfony\Component\HttpFoundation\JsonResponse;

final class ProcessosController extends AbstractController
{
    #[Route('/', name: 'index_processos')]
    public function index(ProcessosRepository $processosRepository, FavoritosRepository $favoritosRepository, string $usuario = 'Admin Admin'): Response
    {
        // dd($favoritosRepository->getFavoritosByUsuario('Admin Admin'));
        return $this->render('processos/index.html.twig', [
            'controller_name' => 'ProcessosController',
            'processos' => $processosRepository->getProcessosComMovimentacoes(),
            'classes_processo' => $processosRepository->getClassesProcesso(),
            'situacoes' => $processosRepository->getSituacoes(),
            'total_processos' => $processosRepository->totalProcessosBySituacao(),
            'favoritos' => $favoritosRepository->getFavoritosByUsuario($usuario)
        ]);
    }

    
    #[Route('/favoritos', name: 'index_processos_favoritos', methods: ['GET'])]
    public function indexFavoritos(ProcessosRepository $processosRepository, FavoritosRepository $favoritosRepository, string $usuario = 'Admin Admin'): Response
    {
        // dd($favoritosRepository->getFavoritosByUsuario('Admin Admin'));
        $filtro = [
            'favorito' => true,
            'usuario' => $usuario
        ];
        // dd($filtro);
        return $this->render('processos/index.html.twig', [
            'controller_name' => 'ProcessosController',
            'processos' => $processosRepository->getProcessosComMovimentacoes($filtro),
            'classes_processo' => $processosRepository->getClassesProcesso(),
            'situacoes' => $processosRepository->getSituacoes(),
            'total_processos' => $processosRepository->totalProcessosBySituacao($filtro),
            'favoritos' => $favoritosRepository->getFavoritosByUsuario($usuario)
        ]);
    }

    #[Route('/busca-processos-filtrado', name: 'busca_processos_filtrado', methods: ['POST'])]
    public function buscaProcessosFiltrado(ProcessosRepository $processosRepository, FavoritosRepository $favoritosRepository, Request $request): Response
    {
        $data =  $request->getPayload()->all();

        $filtro = [
            'situacao' => $data['situacao'] ?? '',
            'processo' => $data['processo'] ?? '',
            'parte' => $data['parte'] ?? '',
            'order' => $data['order'] ?? '',
            'favorito' => $data['favorito'] ?? ''
        ];
        $rs  = $processosRepository->getProcessosComMovimentacoes($filtro);
        $processos = array_map(static fn ($p) => [
            'numero_processo' => $p->getProcesso(),
            'partes' => $p->getAutor() . ' / ' . $p->getReu(),
            'situacao' => $p->getSituacao()->value,
            'classe' => $p->getClasse()->value,
            'ultima_movimentacao' => $p->getMovimentacoes()[0]->getDataMovimentacao() ?? null
        ], $rs);
        $totais = $processosRepository->totalProcessosBySituacao($filtro);
        $totais['PROCESSOS'] = count($processos);
        return new JsonResponse([
            'processos' => $processos,
            'classes_processo' => $processosRepository->getClassesProcesso(),
            'situacoes' => $processosRepository->getSituacoes(),
            'total_processos' => $totais,
            'favoritos' => $favoritosRepository->getFavoritosByUsuario('Admin Admin'),
        ]); 

        // return $this->render('processos/index.html.twig', [
        //     'controller_name' => 'ProcessosController',
        //     'processos' => $processosRepository->getProcessosComMovimentacoes($filtro),
        //     'classes_processo' => $processosRepository->getClassesProcesso(),
        //     'situacoes' => $processosRepository->getSituacoes(),
        //     'total_processos' => $processosRepository->totalProcessosBySituacao($filtro),
        //     'favoritos' => $favoritosRepository->getFavoritosByUsuario('Admin Admin')
        // ]);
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
