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
 Descritivo: Compare se duas variáveis são iguais em valor
 *******************************************************************************/
$var1 = 10;
$var2 = '10';
if ($var1 == $var2) {//somente duas == para comparar valor
    echo "As variáveis são iguais em valor.";
} else {
    echo "As variáveis são diferentes em valor.";
}