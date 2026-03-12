<?php
require_once "models/Produto.php";

$acao = $_GET['acao'] ?? 'listar';

if ($acao == 'listar') {

    $produtos = listarProdutos();

    include "views/listarP.php";
}

if ($acao == 'criar') {

    if ($_POST) {

        $nomeP = $_POST['nomeP'];
        $fornecedor = $_POST['fornecedor'];
        $quantidade = $_POST['quantidade'];
        $fabricante = $_POST['fabricante'];
        $preco = $_POST['preco'];
        $margem = $_POST['margem'];
        $datacadastro = $_POST['datacadastro'];
        $statuspro = $_POST['statuspro'];

        $foto = "";

        if (!empty($_FILES['foto']['name'])) {

            $foto = "img/" . $_FILES['foto']['name'];

            move_uploaded_file($_FILES['foto']['tmp_name'], $foto);
        }

        inserirProduto($nomeP, $fornecedor, $quantidade, $fabricante, $preco, $margem, $datacadastro, $statuspro, $foto);

        header("Location: index.php");
        exit;
    }

    include "views/criar.php";
}

if ($acao == 'editar') {

    $id = $_GET['id'];

    if ($_POST) {

        $nomeP = $_POST['nomeP'];
        $fornecedor = $_POST['fornecedor'];
        $quantidade = $_POST['quantidade'];
        $fabricante = $_POST['fabricante'];
        $preco = $_POST['preco'];
        $margem = $_POST['margem'];
        $datacadastro = $_POST['datacadastro'];
        $statuspro = $_POST['statuspro'];

        $foto = $_POST['foto_atual'];

        if (!empty($_FILES['foto']['name'])) {

            $foto = "img/" . $_FILES['foto']['name'];

            move_uploaded_file($_FILES['foto']['tmp_name'], $foto);
        }

        atualizarProduto($id, $nomeP, $fornecedor, $quantidade, $fabricante, $preco, $margem, $datacadastro, $statuspro, $foto);

        header("Location: index.php");
        exit;
    }

    $produto = buscarProduto($id);

    include "views/editar.php";
}

if ($acao == 'excluir') {

    excluirProduto($_GET['id']);

    header("Location: index.php");
    exit;
}