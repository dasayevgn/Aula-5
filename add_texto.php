<?php
    $frase = $_REQUEST["frase"];

    $arquivo = fopen("teste.txt", "a"); //a = appen|adicionar

    fwrite($arquivo,"\n$frase");

    fclose($arquivo);

    
    $arquivo = fopen("teste.txt","r"); //r = read|ler

    while (!feof($arquivo)) {
        $linha = fgets($arquivo); // ler uma linha
        echo "$linha <br>";
    }

fclose($arquivo);
?>