<?php

    require("connector.php");

    if(isset($_POST)){

        $email = $_POST["email"];
        $nome = $_POST["nome"];
        $estado = $_POST["estado"];
        $data_nasc = $_POST["data_nasc"];
        $senha = $_POST["senha"];

        $query = "INSERT INTO tblusuarios (email, nome, 
        estado, data_nasc, senha)
        VALUES ('$email','$nome','$estado','$data_nasc','$senha')";

        $stmt = $pdo->prepare($query);
        $stmt->execute();

        header("Location: index.php");

    }