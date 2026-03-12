<h2>Editar Usuário</h2>

<form method="POST" enctype="multipart/form-data">
    
Nome:
<input type="text" name="nome" value="<?= $usuario['nome'] ?>" required><br><br>

Email: 
<input type="email" name="email" value="<?= $usuario['email'] ?>" required><br><br>  

Senha: 
<input type="password" name="senha" value="<?= $usuario['senha'] ?>" required><br><br>  

Login: 
<input type="text" name="login" value="<?= $usuario['login'] ?>" required><br><br>  

<?php if ($usuario['imagem']) { ?>
    <img src="<?= $usuario['imagem'] ?>" alt="Imagem do usuário" width="100"><br>
<?php } ?>

Nova Imagem: 
<input type="file" name="imagem"><br><br>

<input type="hidden" name="imagem_atual" value="<?php echo $usuario['imagem'] ?>">

<button type="submit">Atualizar</button>

</form>