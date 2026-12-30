<?php

declare(strict_types=1);

namespace App\DataFixtures;

use App\Entity\Favoritos;
use App\Entity\Movimentacoes;
use App\Entity\Processos;
use App\Enum\ClassesEnum;
use App\Enum\SituacoesEnum;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

final class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $classes = ClassesEnum::cases();
        $situacoes = SituacoesEnum::cases();

        $autores = [
            'Maria Silva',
            'João Souza',
            'Fernando Lima',
            'Carlos Pereira',
            'Ana Costa',
            'Lucas Fernandes',
            'Mariana Rocha',
        ];

        $reus = [
            'Alice Martins',
            'Bruno Almeida',
            'Carla Fernandes',
            'Daniel Rocha',
            'Eduardo Gomes',
            'Fernanda Lima',
            'Gabriel Santos',
        ];

        $titulos = [
            'Processo distribuído',
            'Despacho registrado',
            'Concluso para decisão',
            'Intimação expedida',
        ];

        $processos = [];

        for ($i = 1; $i <= 20; $i++) {
            $processo = new Processos();
            $processo
                ->setProcesso(sprintf(
                    '%07d-%02d.%04d.8.19.0001',
                    1000000 + $i,
                    10 + ($i % 90),
                    2024 + ($i % 3),
                ))
                ->setAutor($autores[($i - 1) % count($autores)])
                ->setReu($reus[($i - 1) % count($reus)])
                ->setClasse($classes[($i - 1) % count($classes)])
                ->setSituacao($situacoes[($i - 1) % count($situacoes)])
                ->setDataInicio(new \DateTime(sprintf('-%d days', 365 + ($i * 7))));

            $manager->persist($processo);
            $processos[] = $processo;

            $quantidadeMovimentacoes = 2 + ($i % 3);

            for ($j = 0; $j < $quantidadeMovimentacoes; $j++) {
                $movimentacao = new Movimentacoes();
                $movimentacao
                    ->setDataMovimentacao(new \DateTime(sprintf(
                        '-%d days',
                        20 + (($quantidadeMovimentacoes - $j - 1) * 15) + ($i % 10),
                    )))
                    ->setTitulo($titulos[($i + $j - 1) % count($titulos)])
                    ->setDescricao(sprintf(
                        'Movimentação de demonstração %d do processo %d.',
                        $j + 1,
                        $i,
                    ))
                    ->setProcesso($processo);

                $processo->addMovimentacao($movimentacao);
                $manager->persist($movimentacao);
            }
        }

        $manager->flush();

        foreach ([0, 5, 10, 15] as $indice) {
            $processoId = $processos[$indice]->getId();

            if ($processoId === null) {
                throw new \LogicException('O processo deveria ter sido persistido antes de criar o favorito.');
            }

            $favorito = new Favoritos();
            $favorito
                ->setUsuario('Admin Admin')
                ->setProcessoId($processoId);

            $manager->persist($favorito);
        }

        $manager->flush();
    }
}