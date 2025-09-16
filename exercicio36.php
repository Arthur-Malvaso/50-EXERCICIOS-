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
 Descritivo: calcule o IMC e classifique o resultado.
 *******************************************************************************/
$peso = 70; // Troque pelo seu peso
$altura = 1.75; // Troque pela sua altura

$imc = $peso / ($altura * $altura);
echo "Seu IMC é: " . number_format($imc, 2);
echo " ";
if ($imc < 18.5) {
    echo "Classificação: Abaixo do peso";
} elseif ($imc < 25) {
    echo "Classificação: Peso normal";
} elseif ($imc < 30) {
    echo "Classificação: Sobrepeso";
} elseif ($imc < 35) {
    echo "Classificação: Obesidade grau I";
} elseif ($imc < 40) {
    echo "Classificação: Obesidade grau II";
} else {
    echo "Classificação: Obesidade grau III";
}
?>
