<?php
include("config.php");

// ADD
if (isset($_POST['add'])) {

    $id = count($_SESSION['dividas']) + 1;

    $_SESSION['dividas'][] = array(
        "id" => $id,
        "nome" => $_POST['nome'],
        "tipo" => $_POST['tipo'],
        "descricao" => $_POST['descricao'],
        "valor" => (float)$_POST['valor'],
        "status" => $_POST['status']
    );
}

// DELETE
if (isset($_GET['delete'])) {

    foreach ($_SESSION['dividas'] as $key => $d) {
        if ($d['id'] == $_GET['delete']) {
            unset($_SESSION['dividas'][$key]);
        }
    }
}

// EDIT
if (isset($_POST['editar'])) {

    foreach ($_SESSION['dividas'] as $key => $d) {
        if ($d['id'] == $_POST['id']) {

            $_SESSION['dividas'][$key]['nome'] = $_POST['nome'];
            $_SESSION['dividas'][$key]['tipo'] = $_POST['tipo'];
            $_SESSION['dividas'][$key]['descricao'] = $_POST['descricao'];
            $_SESSION['dividas'][$key]['valor'] = (float)$_POST['valor'];
            $_SESSION['dividas'][$key]['status'] = $_POST['status'];
        }
    }
}

header("Location: gerenciar.php");
exit;
?>