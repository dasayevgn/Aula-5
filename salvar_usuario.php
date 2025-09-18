<?php

$arquivo_json = 'usuario.json';

//1. Receba os dados do formulário via POST
if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $nome = $_POST['nome'];
    $email = $_POST['email'];

    if (file_exists($arquivo_json)) {
        $conteudo_json = file_get_contents($arquivo_json);
        $usuarios = json_decode($conteudo_json, true);
    
        // Trata o caso de arquivo corrompido ou vazio
        if ($usuarios === null || !is_array($usuarios)) {
            $usuarios = [];
        }
    } else {
    // Se o arquivo não existe, cria um array vazio
    $usuarios = [];
    }
    $novo_id = count($usuarios) + 1; // ID simples
    $novo_usuario = [
    'id' => $novo_id,
    'nome' => $nome,
    'email' => $email
    ];

    $usuarios[] = $novo_usuario;

    $novo_conteudo_json = json_encode($usuarios, JSON_PRETTY_PRINT);


    if (file_put_contents($arquivo_json, $novo_conteudo_json)) {
        echo "Usuário cadastrado com sucesso!<br>";

        $conteudo_json = file_get_contents($arquivo_json);
        $usuarios = json_decode($conteudo_json, true);

        foreach($usuarios as $usuario){
        echo $usuario['id']."<br>";
        echo $usuario['nome']."<br>";
        echo $usuario['email']."<br>";
        echo "--------------------- <br>";
    }
    } else {
        echo "Erro ao salva o usuário.";
    
    }

} else {
    "Método de requisição inválida";
}
?>