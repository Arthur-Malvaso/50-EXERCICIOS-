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
 Descritivo: Crie uma condição que verifique se um triângulo é válido
 *******************************************************************************/

$lado1 = 3;
$lado2 = 4;
$lado3 = 5;
//Se um triângulo tem lados com medidas $lado1, $lado2 e $lado3, as seguintes três desigualdades devem ser verdadeiras simultaneamente para que ele possa existir:
if ($lado1 + $lado2 > $lado3 && $lado1 + $lado3 > $lado2 && $lado2 + $lado3 > $lado1) {
    echo "O triângulo é válido.";
} else {
    echo "O triângulo não é válido.";
}