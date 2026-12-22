<?php

namespace App\Enum;
enum ClassesEnum: string
{
    case ACAO_CIVEL_PUBLICA = 'Ação Cível Pública';
    case MANDADO_DE_SEGURANCA = 'Mandado de segurança';
    case EXECUCAO_FISCAL = 'Execução Fiscal';
    case PROCEDIMENTO_COMUM_CIVEL = 'Procedimento Comum Cível';
    case COBRANCA = 'Cobrança';
    case ACAO_DE_DESPEJO = 'Ação de despejo';
    case INDENIZACAO_POR_DANOS_MORAIS = 'Indenização por danos morais';
    case ACAO_PREVIDENCIARIA = 'Ação previdenciária';
}