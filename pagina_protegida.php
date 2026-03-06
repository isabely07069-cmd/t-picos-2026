<?php
$usuario = $_POST["usuario"];
$senha = $_POST["senha"];


if ($usuario == "usuario" && $senha == "4321") {
    echo "Bem-vindo, $usuario! Seu cargo é Administrador.";
}
else {
    echo " Nome de usuário ou senha incorretos.";
}

