<?php
session_start();

include "app/config/conexao.php";
include "models/Usuario.php";
include "controllers/UsuarioController.php";

if (isset($_SESSION['adm'])) {

    $foto = $_SESSION['imagem'] ?? 'img/foto.jpg';

    echo "<p>";
    echo "<img src='$foto' alt='Foto do usuário' style='width:100px;height:100px;border-radius:100%;vertical-align:middle;margin-right:10px;'>";
    echo "Bem-vindo, " . $_SESSION['adm'] . "! ";
    echo "<a href='index.php?acao=logout'>Sair</a>";
    echo "</p>";

} else {
    include "views/login.php";
}