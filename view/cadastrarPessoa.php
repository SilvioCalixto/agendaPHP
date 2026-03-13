<?php 
    namespace Projeto\view;
    require_once("../model/Pessoa.php");// chamanda o arquivo
    require_once("../model/Endereco.php");
use Projeto\model\Pessoa; // chamando a classe que est´ano arquivo pessoa.php
use Projeto\model\Endereco;
    //Intanciar uma váriavel da classe pessoa
    // $pessoa = new Pessoa(); //Conexão direta com o objeto vazio
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../css/style.css">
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
      <label>Status: </label>
      <input type="text" name="status" id="status">
      <br>
      <label>Logradouro: </label>
      <input type="text" name="logradouro" id="logradouro">
      <br>
      <label>Número: </label>
      <input type="number" name="numero" id="numero">
      <br>
      <label>Bairro: </label>
      <input type="text" name="bairro" id="bairro">
      <br>
      <label>Cep: </label>
      <input type="number" name="cep" id="cep">
      <br>
      <label>Complemento: </label>
      <input type="text" name="complemento" id="complemento">
      <br>
      <label>Cidade: </label>
      <input type="text" name="cidade" id="cidade">
      <br>
      <label>Estado: </label>
      <input type="text" name="estado" id="estado">
      <br>
      <label>País: </label>
      <input type="text" name="pais" id="pais">
      <br>
      <div class="buttons">
        <button type="submit">Cadastrar</button>
        <button><a href="index.php">Voltar</a></button>
      </div>
    </form>
    <?php
            try{
              $codigo          = $_POST['codigo'];
              $nome           = $_POST['nome'];
              $cpf            = $_POST['cpf'];
              $telefone       = $_POST['telefone'];
              $status         = $_POST['status'];
              $logradouro     = $_POST['logradouro'];
              $numero         = $_POST['numero'];
              $bairro         = $_POST['bairro'];
              $cep            = $_POST['cep'];
              $complemento    = $_POST['complemento'];
              $cidade         = $_POST['cidade'];
              $estado         = $_POST['estado'];
              $pais           = $_POST['pais'];

          //Agora vou trazer os dados do formulário
              //Instanciar a variável com dados
              
              $endereco = new Endereco($codigo, $logradouro, $numero, $bairro, $cep, $complemento, $cidade, $estado, $pais);

              $pessoa = new Pessoa($codigo, $nome, $cpf, $telefone, $endereco, $status);
            }catch(Exception $erro){
              echo "Algo deu errado!!!<br><br> $erro";
            }
        
        ?>

    <h3>
      <?php
         echo $pessoa->imprimir();
      ?>
    </h3>
    
</body>
</html>