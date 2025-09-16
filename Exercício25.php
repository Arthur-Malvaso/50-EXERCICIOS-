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
 Descritivo: 25- Compare se "10" (string) é igual a 10 (número).
 *******************************************************************************/

// Comparando string e número
if ("10" == 10) {
    echo '"10" == 10 → São iguais com ==';
} else {
    echo '"10" == 10 → Não são iguais';
}

echo "<br>";

if ("10" === 10) {
    echo '"10" === 10 → São idênticos';
} else {
    echo '"10" === 10 → Não são idênticos';
}
?>
