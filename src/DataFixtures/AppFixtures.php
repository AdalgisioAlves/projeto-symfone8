<?php

namespace App\DataFixtures;


use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\Movimentacoes;
use App\Entity\Processos;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // popular banco com dados de exemplo
        $reg = 20;
        while ($reg > 0) {
            $processo = new Processos();
            $partes = $processo->getPartes();
            $tiposDespachos = $processo->getTiposDespachos();
            $classeId = $processo->getClasse();
            $processo->setClasseId($classeId['id']);
            $processo->setSituacaoId(1);
            $processo->setDataInicio(new \DateTime());
            $processo->setProcesso($processo->gerarNumeroProcesso());
            $processo->setAutor($partes['autor']);
            $processo->setReu($partes['reu']);
            $processo->setSituacaoId(1);
            $manager->persist($processo);
            $manager->flush();

            $movimentacao = new Movimentacoes();
            $movimentacao->setDataMovimentacao(new \DateTime());
            $movimentacao->setTitulo($tiposDespachos['tipo']);
            $movimentacao->setDescricao($tiposDespachos['descricao']);
            $movimentacao->setProcessoId($processo->getId());
            $manager->persist($movimentacao);

            $manager->flush();
            $reg--;
        }
    }
}
