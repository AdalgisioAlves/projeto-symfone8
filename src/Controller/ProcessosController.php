<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\ProcessosRepository;

final class ProcessosController extends AbstractController
{
    #[Route('/', name: 'index_processos')]
    public function index(ProcessosRepository $processosRepository): Response
    { 
        
        // $dadosprocessos = [];
        // foreach ($processosRepository->findAll() as $processo) {
        //     // Pega os movimentos do processo
        //     foreach ($processo->getMovimentacoes() as $movimentacao) {
        //         $dadosprocessos[] = [
        //             'processo' => $processo,
        //             'movimentacao' => $movimentacao,
        //         ];
        //     }
             

        // }
            $dadosprocessos = $processosRepository->getProcessosComMovimentacoes();
            // dd($dadosprocessos[0]->getMovimentacoes()[0]->getDataMovimentacao() );
            return $this->render('processos/index.html.twig', [
                'controller_name' => 'ProcessosController',
                'processos' => $processosRepository->getProcessosComMovimentacoes(),
                'classes_processo' => $processosRepository->getClassesProcesso(),
                'situacoes' => $processosRepository->getSituacoes(),
            ]);
    }
}
