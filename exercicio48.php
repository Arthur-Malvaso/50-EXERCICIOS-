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
 Descritivo: Crie um ternário que retorne "Frio" se temperatura < 15, "Agradável" se entre 15-25, "Quente" se > 
25.
 *******************************************************************************/

$temperatura = 15;

 
$descricao = ($temperatura < 15) ? "Frio" : (($temperatura <= 25) ? "Agradável" : "Quente");

echo "A temperatura é $temperatura °C → $descricao";
?>
