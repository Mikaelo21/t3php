<!--Trabalho de Mikael Alano e Guilherme Correa-->
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"><!--link do bootstrap -->
    <link rel="stylesheet" href="index.css">
    <link rel="icon" type="image/png" href="images/M-removebg-preview.png">
    <link rel="icon" type="image/png" href="imagens/disco.png">
</head>
<body class="bg-secondary">
<div class="d-flex">

  <!-- MENU LATERAL -->
  <div class="bg-dark text-white p-3 caixa-esquerda d-flex flex-column vh-100" >
    <h4><a href="index.html" class="text-white">Menu</a></h4>
    <ul class="nav flex-column">
      <li class="nav-item">
        <details>
          <summary class="nav-link text-white m-1 animacao">Discos</summary>
          <ul class="nav flex-column ms-3">
            <li class="nav-item">
              <a href="bt1.html" class="nav-link text-white btn btn-outline-warning m-1 animacao">MPB</a>
            </li>
            <li class="nav-item">
              <a href="bt2.html" class="nav-link text-white btn btn-outline-success m-1 animacao">Reggae</a>
            </li>
            <li class="nav-item">
              <a href="bt3.html" class="nav-link text-white btn btn-outline-info m-1 animacao">Classicas</a>
            </li>
            <li class="nav-item">
              <a href="bt4.html" class="nav-link text-white btn btn-outline-primary m-1 animacao">Jazz</a>
            </li>
            <li class="nav-item">
              <a href="bt5.html" class="nav-link text-white btn btn-outline-danger m-1 animacao">Sertanejo</a>
            </li>
          </ul> 
      </li>
      <li class="nav-item">
        <a href="pi1.html" class="nav-link text-white m-1 animacao">Login</a>
      </li>
      <li class="nav-item">
        <a href="pi2.html" class="nav-link text-white m-1 animacao">Cadastro</a>
      </li>

    </ul>
    <div class="loader mx-auto mt-auto">
  <div class="loader__bar"></div>
  <div class="loader__bar"></div>
  <div class="loader__bar"></div>
  <div class="loader__bar"></div>
  <div class="loader__bar"></div>
  <div class="loader__ball"></div>
</div>
  </div>
  <div class="container justify-content-center align-items-center d-flex flex-column">
  


  <div class="card shadow bg-dark p-3 mt-3">
            <div class="card-body  d-flex flex-column ">
<?php 

    if(isset($_POST['submit'])){

    $nome = trim($_POST['nome']); //função trim retira os espaços no inicio e no final, o senhor falou que programa bom é aquele que não da erro assim
    $sobrenome = trim($_POST['sobrenome']);
    $email = trim($_POST['email']);
    $senha = trim($_POST['senha']);
    $conta = 0;

    $dados = [
      $nome,
      $sobrenome,
      $email,
      $senha
    ];

    foreach($dados as $dado){
      if(empty($dado)) //pesquisei uma função que verifica se a variavel é vazia, pois se fosse só com "" o usuario poderia dar espaço e o programa entenderia como preenchido
      $conta++;
    }
    
    if($conta <= 0){
      echo "<p class='card-text bg-success text-light card p-2 text-center'> CADASTRO CONCLUIDO </p>";
    }else{
      echo "<p class='card-text bg-danger text-light card p-2 text-center'> CADASTRO FALHOU </p>";
    }
    if(empty($nome) == false){
      echo "<p class='card-text bg-light text-dark card p-2 anmdisco'> NOME: $nome </p>";
    }else{
      echo "<p class='card-text bg-light text-dark card p-2 anmdisco'> NOME: Input Vazio</p>";
      
      
    }
    if(empty($sobrenome) == false){
      echo "<p class='card-text bg-light text-dark card p-2 anmdisco'> SOBRENOME: $sobrenome </p>";
    }else{
      echo "<p class='card-text bg-light text-dark card p-2 anmdisco'> SOBRENOME: input Vazio </p>";
      
    }
    if(empty($email) == false){
      echo "<p class='card-text bg-light text-dark card p-2 anmdisco'> EMAIL: $email </p>";
    }else{
      echo "<p class='card-text bg-light text-dark card p-2 anmdisco'> EMAIL: Input Vazio </p>";
      
    }
    if(empty($senha) == false){
      echo "<p class='card-text bg-light text-dark card p-2 anmdisco'> SENHA: $senha </p>";

    }else{
      echo "<p class='card-text bg-light text-dark card p-2 anmdisco'> SENHA: input Vazio</p>";
      
    }
    if($conta <= 0){
      echo "<a href='index.html' class='btn btn-outline-light d-flex justify-content-center'>Voltar para pagina inicial</a>";
    }else{
      echo "<a href='pi2.html' class='btn btn-outline-light d-flex justify-content-center'>Voltar para pagina de cadastro</a>";
    }
    
    }else{
        echo "<p class='card-text bg-dark text-white card p-3 d-flex justify-content-center align-items-center'> Você não deveria estar aqui";
        echo "<a href='index.html' class='btn btn-outline-light m-2'>Voltar para pagina inicial</a>";
        return $conta = 1;
    }
?>


              </div>
              
              </div>
        </div>
  </div>
</body>

</html>
