<?php
/******************************************************************************
Curso: Engenharia de Software
Disciplina: Linguagem e Técnicas de Programacão
Professor: Flores
Turma: ESOFT-2B
Componentes:
25054416-2 Pedro Henrique Campos de Azevedo
25145454-2 Gustavo Silva Rodrigues
25216341-2 Isadora Tereza Taques Fernandes
25034198-2 Carlos Eduardo dos Santos da Silva
25127229-2 Carlos Alberto Alves de Castro Neto
25087132-2 Matheus Henrique Vieira Baldão
25089203-2 Vitor Gabriel Vieira Baldão

Data: 14 de Setembro de 2025
Descritivo: Crie uma calculadora simples com switch case
*******************************************************************************/


    $num1 = 10;
    $num2 = 5;
    $operacao = '*';
    $resultado;

    switch ($operacao) {
        case '+':
            $resultado = $num1 + $num2;
            break;
        case '-':
            $resultado = $num1 - $num2;
            break;
        case '*':
            $resultado = $num1 * $num2;
            break;
        case '/':
            if ($num2 != 0) {
                $resultado = $num1 / $num2;
            } else {
                echo "Erro: Divisão por zero.";
                exit;
            }
            break;
        default:
            echo "Operação inválida.";
            exit;
    }

    echo "O resultado de $num1 $operacao $num2 é $resultado.";  
?>