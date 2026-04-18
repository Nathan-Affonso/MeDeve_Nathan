<?php
include("config.php");

if (isset($_POST['login'])) {

    $user = isset($_POST['user']) ? $_POST['user'] : "";
    $senha = isset($_POST['senha']) ? $_POST['senha'] : "";

    if ($user == "admin" && $senha == "123") {
        $_SESSION['tipo'] = "admin";
        header("Location: home.php");
        exit;
    } 
    else if ($user == "user" && $senha == "123") {
        $_SESSION['tipo'] = "user";
        header("Location: home.php");
        exit;
    } 
    else {
        $erro = "Login inválido";
    }
}
?>

<link rel="stylesheet" href="style.css">

<div class="box">
    <h2>MEVEDE</h2>

    <?php if (isset($erro)) { echo "<p class='erro'>$erro</p>"; } ?>

    <form method="POST">
        <input type="text" name="user" placeholder="Usuário" required>
        <input type="password" name="senha" placeholder="Senha" required>
        <button name="login">Entrar</button>
    </form>

    <small>
        admin / 123 <br>
        user / 123
    </small>
</div>