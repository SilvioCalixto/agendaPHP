<?php 
    namespace Projeto\view;
    require_once("../model/Pessoa.php");// chamanda o arquivo
    use Projeto\model\Pessoa; // chamando a classe que est´ano arquivo pessoa.php
    //Intanciar uma váriavel da classe pessoa
    $pessoa = new Pessoa(); //Conexão direta com o objeto vazio
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cadastar Pessoa</title>
</head>
<body>
    <h1>Cadastrar Cliente</h1>
    <form action="" method="POST">
      <label>Código: </label>
      <input type="number" name="codigo" id="codigo">
      <br>
      <label>Nome: </label>
      <input type="text" name="nome" id="nome">
      <br>
      <label>CPF: </label>
      <input type="number" name="cpf" id="cpf">
      <br>
      <label>Telefone: </label>
      <input type="text" name="telefone" id="telefone">
      <br>
      <label>Endereço: </label>
      <input type="number" name="endereco" id="endereco">
      <br>
      <label>Status: </label>
      <input type="text" name="status" id="status">
      <br>
      <button type="submit">Cadastrar
      <?php 
          try{
            $codigo   = $_POST['codigo'];
            $nome     = $_POST['nome'];
            $cpf      = $_POST['cpf'];
            $telefone = $_POST['telefone'];
            $endereco = $_POST['endereco'];
            $status   = $_POST['status'];
            //Intanciar a variável com dados
            $pessoa = new pessoa($codigo, $nome, $cpf, $telefone, $endereco, $status);
          }catch(Except $erro){
            echo "Algo deu errado!!!<br><br> $erro"; 
          }
      
      ?>
      </button>
          <?php 
            echo $pessoa->imprimir();
          ?>
    </form>
    <button><a href="index.php">Voltar</a></button>
</body>
</html>