<?php
$nome = $_POST['nome'];
$endereco = $_POST['endereco'];
$idade = $_POST ['idade'];
$sexo = $_POST ['opcao'];



  if ($idade >=18 ){
  echo "minha idade é: $idade<br>" ;
  echo "Endereço:  . $endereco<br>";
    echo "Sexo;  . $sexo<br>";
  }
  
  else 
  echo "menor de idade";
  
  
  
 