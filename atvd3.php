<?php

$mf = $_POST["mf"];

if ($mf <= 1.7) {
    echo "não poderá realizar o exame!";
}

elseif ($mf >= 7.0) {
    echo "o aluno foi aprovado!";
}

else {
    $ne = (50 - (6 * $mf)) / 4;
    echo "o alundo precisa obter nota  $ne no exame para ser aprovado.";
}

