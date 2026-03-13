<?php

namespace Projeto\model; // Determinando o local do arquivo Pessoa
require_once('Endereco.php');
use Projeto\model\Endereco;
class Pessoa
{
  //public -> Todas as outras classes tem acesso, todos tem acesso 
  //protect -> Funciona por herança, Onde tem uma classe mãe ou pai. Só quem faz parte da familia pode ter acesso a este dado.
  //private -> Só quem criou tem acesso

  private int $codigo; //tipo de variavel   GET -> Mostra o conteúdo de uma variável privada
  private string $nome;                     //  SET -> Altera o conteúdo de uma variável privada
  private float $cpf;
  private string $telefone;
  private Endereco $endereco;
  private bool $status; // true or false


  //Primeiro método de qualquer classe
 /* public function __construct()
  {
    $this->codigo   = 0; //instanciando
    $this->nome     = "";
    $this->cpf      = 0;
    $this->telefone = "";
    $this->endereco = "";
    $this->status   = true;
  // } //fim do metodo construtor ---- Não necessario em php*/

  public function __construct(
    int $codigo,
    string $nome,
    float $cpf,
    string $telefone,
    Endereco $endereco,
    bool $status
  ) {

    $this->codigo    = $codigo;
    $this->nome      = $nome;
    $this->cpf       = $cpf;
    $this->telefone  = $telefone;
    $this->endereco  = $endereco;
    $this->status    = $status;
  } // Fim do construtor com parâmetro                           

  //método Get e SET

  public function __get(string $dado): mixed
  {
    return $this->dado;
  } //fim do get;

  public function __set(string $variavel, string $novoDado): void
  {
    $this->variavel = $novoDado;
  } //fim do set

  public function imprimir(): string
  {
    return "<br>Código: " . $this->codigo .
      "<br>Nome: " . $this->nome .
      "<br>CPF: " . $this->cpf .
      "<br>Telefone: " . $this->telefone .
      "<br>Endereço: " . $this->endereco->imprimir() .
      "<br>Status: " . $this->status;
  } //fim do método
} // Fim da classe pessoa

?>