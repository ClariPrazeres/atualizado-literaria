<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Literaría</title>
    <style>
        body {
            background:
                linear-gradient(rgba(105, 44, 0, 0.5),rgba(105, 44, 0, 0.5)),
                url(https://images.unsplash.com/photo-1554290410-4be2dfbe66f8?fm=jpg&q=60&w=3000&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1yZWxhdGVkfDJ8fHxlbnwwfHx8fHw%3D) no-repeat;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        div {
            background-color: #743014;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            padding: 80px;
            border-radius: 17px;
            color:whitesmoke;
        }
        input {
            padding: 15px;
            background-color: whitesmoke;
            border-radius: 10px;
            outline: none;
            font-size: 15px;
            width: 89%;
        }
        .button {
            background-color: #e8d1a7;
            border: none;
            padding: 15px;
            border-radius: 10px;
            width: 100%;
            color: rgb(12, 4, 3);
            font-size: 15px;
        }

        .cadastro {
            color: white;
            text-decoration: none;
        }

        .cadastro:hover {
            color: #e8d1a7;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div>
        <h1>Login</h1>
        <form action="teste_login.php" method="POST">
            <label for="email">Email:</label> <br>
            <input type="email" name="email" required placeholder="Email">
            <br><br>
            <label for="senha">Senha:</label> <br>
            <input type="password" name="senha" required placeholder="Senha">
            <br><br>
            <input class="button" type="submit" name="submit" value="enviar">
            <h5>Não tem uma conta? Clique aqui e <a href="index.php" class="cadastro">cadastre-se</a></h5>
            <h5>Para administradores,<a href="acesso.php" class="cadastro"> clique aqui</a></h5>
        </form>
    </div>

    <script>
        function validateForm() {
            let x = document.forms["myForm"]["fname"].value;
            if (x == "") {
                alert("Name must be filled out");
                return false;
            }
        }
    </script>
</body>
</html>