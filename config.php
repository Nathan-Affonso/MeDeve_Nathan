<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['dividas'])) {

    $_SESSION['dividas'] = array();

    $_SESSION['dividas'][] = array(
        "id" => 1,
        "nome" => "João",
        "tipo" => "Me Deve",
        "descricao" => "Empréstimo",
        "valor" => 150.50,
        "status" => "Pendente"
    );
}
?>