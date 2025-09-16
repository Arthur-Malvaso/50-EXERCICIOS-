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
 Descritivo: 35- Faça um programa que mostre mensagem diferente para manhã, tarde e noite.
 *******************************************************************************/


// Mostrar mensagem diferente para manhã, tarde e noite
$hora = date("H"); // pega a hora atual (00–23)

if ($hora >= 5 && $hora < 12) {
    echo "Bom dia!";
} elseif ($hora >= 12 && $hora < 18) {
    echo "Boa tarde!";
} else {
    echo "Boa noite!";
}
?>
