<?php

$num = $_REQUEST["num"];


function calculartaboada($num){
    $resultado;
    $tabuada = fopen("tabuada.txt", "w"); //a = appen|adicionar
    for ($i=1; $i<=10; $i++){
        $resultado=$i*$num;

        fwrite($tabuada,"$i x $num = $resultado\n");
        
    }
    fclose($tabuada);

}

calculartaboada($num);

$tabuada = fopen("tabuada.txt","r"); //r = read|ler

while (!feof($tabuada)) {
    $linha = fgets($tabuada); // ler uma linha
    echo "$linha <br>";

}
fclose($tabuada);


?>