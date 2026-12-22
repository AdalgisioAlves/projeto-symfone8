<?php

declare(strict_types=1);

namespace App\Enum;

enum SituacoesEnum: string
{
    case EM_ANDAMENTO = 'Em andamento';
    case CONCLUIDO = 'Concluído';
    case SUSPENSO = 'Suspenso';
    case ARQUIVADO = 'Arquivado';
    case BAIXADO = 'Baixado';
}