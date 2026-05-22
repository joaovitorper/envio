<?php
if(isset($_POST['submit']) || $_SERVER['REQUEST_METHOD'] === 'POST') {

    // Pasta onde os arquivos serão salvos
    $target_dir = "imagens/";

    // Cria a pasta se não existir
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    // Nome completo do arquivo
    $target_file = $target_dir . basename($_FILES["arquivo"]["name"]);
    $uploadOk = 1;

    // Extensão do arquivo em minúsculo
    $fileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Verifica se o arquivo foi selecionado
    if(empty($_FILES["arquivo"]["name"])) {
        echo "Nenhum arquivo selecionado.<br>";
        $uploadOk = 0;
    }

    // Verifica se é uma imagem
    $check = getimagesize($_FILES["arquivo"]["tmp_name"]);
    if($check !== false) {
        echo "Arquivo é uma imagem - " . $check["mime"] . "<br>";
    } else {
        echo "Arquivo não é uma imagem.<br>";
        $uploadOk = 0;
    }

    // Verifica se o arquivo já existe
    if (file_exists($target_file)) {
        echo "Desculpe, o arquivo já existe.<br>";
        $uploadOk = 0;
    }

    // Limite de tamanho (500 KB)
    if ($_FILES["arquivo"]["size"] > 500000) {
        echo "Desculpe, seu arquivo é muito grande.<br>";
        $uploadOk = 0;
    }

    // Permite apenas certos tipos
    if($fileType != "jpg" && $fileType != "png" && $fileType != "jpeg" && $fileType != "gif") {
        echo "Desculpe, apenas JPG, JPEG, PNG & GIF são permitidos.<br>";
        $uploadOk = 0;
    }

    // Faz o upload se estiver tudo certo
    if ($uploadOk == 1) {
        if (move_uploaded_file($_FILES["arquivo"]["tmp_name"], $target_file)) {
            echo "O arquivo ". htmlspecialchars(basename($_FILES["arquivo"]["name"])) . " foi enviado com sucesso.<br>";
            // Mostra a imagem enviada
            echo "<img src='$target_file' class='img-fluid' alt='Imagem enviada'>";
        } else {
            echo "Desculpe, houve um erro ao enviar seu arquivo.<br>";
        }
    } else {
        echo "Seu arquivo não foi enviado.<br>";
    }
}
?>