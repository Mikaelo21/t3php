<!--Trabalho de Mikael Alano e Guilherme Correa-->
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MPB</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"><!--link do bootstrap -->
    <link rel="stylesheet" href="index.css">
    <link rel="icon" type="image/png" href="images/M-removebg-preview.png">
    <link rel="icon" type="image/png" href="imagens/disco.png">
</head>
<body>
<div class="d-flex body1 ">
 <div class="bg-dark text-white p-3 caixa-esquerda d-flex flex-column">
    <h4><a href="index.html" class="text-white">Menu</a></h4>
    <ul class="nav flex-column">
      <li class="nav-item">
        <details id="">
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
          </details>
      </li>
      
      <li class="nav-item">
        <a href="pi1.html" class="nav-link text-white m-1 animacao">Login</a>
      </li>
      <li class="nav-item">
        <a href="pi2.html" class="nav-link text-white m-1 animacao">Cadastro</a>
      </li>
      <li class="nav-item">
        <a href="disco.html" class="nav-link text-white m-1 animacao">Adicionar Discos</a>
      </li>
      
    
    </ul>
    <div class="loader2 mt-auto mx-auto"></div>
  </div>
  
   <div class="container2 container-fluid">
  <div class="d-flex flex-wrap gap-3">

<?php
if (!file_exists("banco.txt")) {
    echo "<p class='text-center'>Nenhum disco adicionado ainda.</p>";
} else {

    $linhas = file("banco.txt");

    foreach ($linhas as $linha) {
      
        $campos = [];
$campo = "";

for ($i = 0; $i < strlen($linha); $i++) {
    if ($linha[$i] == ";") {
        $campos[] = $campo;
        $campo = "";
    } else {
        $campo .= $linha[$i];
    }
}


$campos[] = $campo;
        $nome = $campos[0];
        $detalhe = $campos[1];
        $genero = $campos[2];
        $imagem = $campos[3];

        echo "
        <div class='card shadow p-3 caixa1 mt-3 anmdisco back1'>
            <div class='card-body d-flex flex-column align-items-center'>
                <img class='w-75' src='imagens/$imagem' alt='$nome'>
                <p class='fw-bold h2'>Nome: $nome</p>
                <p>Detalhes: $detalhe</p>
                <p>Gênero: $genero</p>
            </div>
        </div>
        ";
    }
}
?>

</div>
            
        </div>
            
        </div>
        

        <script src="index.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>