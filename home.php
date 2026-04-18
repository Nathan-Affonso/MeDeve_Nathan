<?php
include("config.php");

if (!isset($_SESSION['tipo'])) {
    header("Location: index.php");
    exit;
}

$filtro = isset($_GET['tipo']) ? $_GET['tipo'] : "";
?>

<link rel="stylesheet" href="style.css">

<div class="container grande">

    <div class="topo">
        <h2>Pendências</h2>

        <div>
            <?php if ($_SESSION['tipo'] == "admin") { ?>
                <a href="gerenciar.php">Gerenciar</a> |
            <?php } ?>
            <a href="logout.php">Sair</a>
        </div>
    </div>

    <div class="filtros">
        <a href="home.php">Todos</a>
        <a href="home.php?tipo=Me Deve">Me Deve</a>
        <a href="home.php?tipo=Te Devo">Te Devo</a>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Tipo</th>
            <th>Descrição</th>
            <th>Valor</th>
            <th>Status</th>
        </tr>

        <?php
        foreach ($_SESSION['dividas'] as $d) {

            if ($filtro != "" && $d['tipo'] != $filtro) {
                continue;
            }

            echo "<tr>";
            echo "<td>".$d['id']."</td>";
            echo "<td>".$d['nome']."</td>";
            echo "<td>".$d['tipo']."</td>";
            echo "<td>".$d['descricao']."</td>";
            echo "<td>R$ ".number_format((float)$d['valor'],2,',','.')."</td>";

            if ($d['status'] == "Pago") {
                echo "<td class='pago'>Pago</td>";
            } else {
                echo "<td class='pendente'>Pendente</td>";
            }

            echo "</tr>";
        }
        ?>
    </table>

</div>