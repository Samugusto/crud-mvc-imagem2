<?php
require_once "models/Usuario.php";

$acao = $_GET['acao'] ?? 'listar';

if (!isset($_SESSION['adm']) && $acao != 'login') {
    include "views/login.php";
    exit;
}

if ($acao == 'listar') {

    $usuarios = listarUsuarios();

    include "views/listar.php";
}

if ($acao == 'criar') {

    if ($_POST) {

        $nome = $_POST['nome'];
        $email = $_POST['email'];
        $login = $_POST['login'];
        $senha = $_POST['senha'];
        $papel = $_POST['papel'];

        $imagem = "";

        if (!empty($_FILES['imagem']['name'])) {

            $imagem = "img/" . $_FILES['imagem']['name'];

            move_uploaded_file($_FILES['imagem']['tmp_name'], $imagem);
        }

        inserirUsuario($nome, $email, $imagem, $login, $senha, $papel);

        header("Location: index.php");
        exit;
    }

    include "views/criar.php";
}

if ($acao == 'editar') {

    $id = $_GET['id'];

    if ($_POST) {

        $nome = $_POST['nome'];
        $email = $_POST['email'];

        $imagem = $_POST['imagem_atual'];

        if (!empty($_FILES['imagem']['name'])) {

            $imagem = "img/" . $_FILES['imagem']['name'];

            move_uploaded_file($_FILES['imagem']['tmp_name'], $imagem);
        }

        atualizarUsuario($id, $nome, $email, $imagem);

        header("Location: index.php");
        exit;
    }

    $usuario = buscarUsuario($id);

    include "views/editar.php";
}

if ($acao == 'excluir') {

    excluirUsuario($_GET['id']);

    header("Location: index.php");
    exit;
}

if ($acao == 'login') {

    $login = $_POST['login'] ?? '';
    $senha = $_POST['senha'] ?? '';

    $usuario = login_adm($login, $senha);

    if ($usuario) {

        $_SESSION['adm'] = $usuario['nome'];
        $_SESSION['imagem'] = $usuario['imagem'] ?? 'img/foto.jpg';

        header("Location: index.php");
        exit;

    } else {

        $erro = "Login inválido!";
        include "views/login.php";
    }
}

if ($acao == 'logout') {

    session_destroy();

    header("Location: index.php");
    exit;
}