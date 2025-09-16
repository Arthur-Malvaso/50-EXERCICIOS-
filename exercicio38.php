<?php

/******************************************************************************
 Curso: Engenharia de Software
 Disciplina: Linguagem e Técnicas de Programacão
 Professor: Flores
 Turma: ESOFT-2B
 Componentes: 
             25127229-2 -  Carlos Alberto Alves de Castro Neto
             25212854-2 -  Arthur de Andrade Malvaso
             25054416-2 -  Pedro Henrique Campos de Azevedo
             25145454-2 -  Gustavo Silva Rodrigues
             25216341-2 -  Isadora Tereza Taques Fernandes
             25034198-2 -  Carlos Eduardo dos Santos da Silva
             25087132-2 -  Matheus Henrique Vieira Baldão
             25089203-2 -  Vitor Gabriel Vieira Baldão
 Data: 14 de Setembro de 2025
 Descritivo: Faça um programa que converta temperatura entre Celsius e Fahrenheit baseado em uma escolha.
 *******************************************************************************/

function converterTemperatura($temp, $opcao) {
    if ($opcao == "F") {
        // Celsius → Fahrenheit
        return ($temp * 9/5) + 32;
    } elseif ($opcao == "C") {
        // Fahrenheit → Celsius
        return ($temp - 32) * 5/9;
    } else {
        return null; // opção inválida
    }
}

// Exemplos de uso:
$temperatura = 10;   // valor em graus
$opcao = "F";        // "F" para converter de Celsius → Fahrenheit, "C" para Fahrenheit → Celsius

$resultado = converterTemperatura($temperatura, $opcao);

if ($resultado !== null) {
    if ($opcao == "F") {
        echo "$temperatura °C = $resultado °F";
    } else {
        echo "$temperatura °F = $resultado °C";
    }
} else {
    echo "Opção inválida!";
}
?>
