<h2>Lista de Usuários</h2>
<br><br>
<a href="index.php?acao=criar">Novo Usuário</a>
<br><br>
<table border="01" >
    <tr>
        <th>ID</th>
        <th>Nome</th>
        <th>Email</th>
        <th>Imagem</th>
        <th>Ações</th>
    </tr>

    <?php foreach ($usuarios as $u) { ?>
    <tr>
        <td><?= $u['id'] ?></td>
        <td><?= $u['nome'] ?></td>
        <td><?= $u['email'] ?></td>
        <td><img src="<?= $u['imagem'] ?>" alt="Imagem do usuário" width="100"></td>

        <td>
            <a href="index.php?acao=editar&id=<?php echo $u['id'] ?>">Editar</a>
            <a href="index.php?acao=excluir&id=<?php echo $u['id'] ?>">Excluir</a>
        </td>
    </tr>

<?php } ?>

</table>
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

h2{
    margin-bottom: 5px;
    background-color: #2c2a2ae0
}
body{
    font-family: 'Comic Sans MS', cursive;
    text-align:center;
    background-color: #5ae1b2
}
a{

    text-decoration: none;
    margin: 25px;
    color: #3E2723;
    background-color: #ffedac;
    border-radius: 6px;
    padding: 10px;
    display: flex;
    justify-self: center;
}
a:hover{
    background-color: #FFF8E1;
    color: #3E2723;
    transition: 0.3s;
}
table {
    border-radius: 5px;
    background-color: #cfa76b99;
    border: none;
    width: 50%;
    margin-left: 350px
}

table th, td {
    padding: 5px;
    border: none;
}
img{
    border-radius: 10px;
}
th, td {

    padding: 10px;
    text-align: center;
    vertical-align: middle; 
}
</style>