<?php
/*****************************************************************************
Curso: Engenharia de Software
Disciplina: Linguagem e Técnicas de Programacão
Professor: Flores
Turma: ESOFT-2B
Componentes:
25212854-2 Arthur de Andrade Malvaso
25054416-2 Pedro Henrique Campos de Azevedo


Data: 14 de Setembro de 2025
Descritivo: .Escreva um script que determine o maior entre três números
*******************************************************************************/


$num1 = 10;
$num2 = 20; 
$num3 = 15;

if ($num1 > $num2 && $num1 > $num3) {
    echo "O maior número é: " . $num1;
} elseif ($num2 > $num1 && $num2 > $num3) {
    echo "O maior número é: " . $num2;
} elseif ($num3 == $num1 && $num3 == $num2) {
    echo "Os números são iguais";
} else {
    echo "O maior número é: " . $num3;
}

?>