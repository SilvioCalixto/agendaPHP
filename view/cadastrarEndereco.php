<?php

namespace Projeto\view;

require_once("../model/Endereco.php");
require_once("../model/Pessoa.php");
use Projeto\model\Endereco;
use Projeto\model\Pessoa;
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../css/style.css">
  <title>Cadastrar Endereço</title>
</head>

<body>
  <h1>Cadastrar Endereço</h1>
  <form action="" method="POST">
    <label>Código: </label>
    <input type="number" name="codigo" id="codigo">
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
      <button type="submit">Cadastrar
        <?php
        try {
          $codigo         = $_POST['codigo'];
          $logradouro     = $_POST['logradouro'];
          $numero         = $_POST['numero'];
          $bairro         = $_POST['bairro'];
          $cep            = $_POST['cep'];
          $complemento    = $_POST['complemento'];
          $cidade         = $_POST['cidade'];
          $estado         = $_POST['estado'];
          $pais           = $_POST['pais'];

          $endereco = new endereco(
            $codigo,
            $logradouro,
            $numero,
            $bairro,
            $cep,
            $complemento,
            $cidade,
            $estado,
            $pais
          );
        } catch (Except  $erro) {
          echo "Algo deu errado!!!<br><br> $erro";
        }

        ?>
      </button>
      <button><a href="index.php">Voltar</a></button>
    </div>

  </form>
  <?php
  echo $endereco->imprimir();
  ?>
</body>

</html>