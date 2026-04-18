<?php
include("config.php");

if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] != "admin") {
    header("Location: home.php");
    exit;
}
?>

<link rel="stylesheet" href="style.css">

<div class="container grande">

    <div class="topo">
        <h2>Gerenciar</h2>
        <div>
            <a href="home.php">Voltar</a> |
            <a href="logout.php">Sair</a>
        </div>
    </div>

    <div class="card">
        <form method="POST" action="actions.php">

            <input type="text" name="nome" placeholder="Nome da pessoa" required>

            <select name="tipo">
                <option value="Me Deve">Me Deve</option>
                <option value="Te Devo">Te Devo</option>
            </select>

            <input type="text" name="descricao" placeholder="Descrição" required>

            <input type="number" step="0.01" name="valor" required>

            <select name="status">
                <option value="Pendente">Pendente</option>
                <option value="Pago">Pago</option>
            </select>

            <button name="add">Adicionar</button>

        </form>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Tipo</th>
            <th>Descrição</th>
            <th>Valor</th>
            <th>Status</th>
            <th>Ações</th>
        </tr>

        <?php
        foreach ($_SESSION['dividas'] as $d) {

            if (isset($_GET['edit']) && $_GET['edit'] == $d['id']) {

                echo "<tr>";
                echo "<form method='POST' action='actions.php'>";

                echo "<td>".$d['id']."</td>";
                echo "<td><input name='nome' value='".$d['nome']."' required></td>";

                echo "<td>
                        <select name='tipo'>
                            <option value='Me Deve' ".($d['tipo']=="Me Deve"?"selected":"").">Me Deve</option>
                            <option value='Te Devo' ".($d['tipo']=="Te Devo"?"selected":"").">Te Devo</option>
                        </select>
                      </td>";

                echo "<td><input name='descricao' value='".$d['descricao']."' required></td>";
                echo "<td><input type='number' step='0.01' name='valor' value='".$d['valor']."' required></td>";

                echo "<td>
                        <select name='status'>
                            <option value='Pendente' ".($d['status']=="Pendente"?"selected":"").">Pendente</option>
                            <option value='Pago' ".($d['status']=="Pago"?"selected":"").">Pago</option>
                        </select>
                      </td>";

                echo "<td>";
                echo "<input type='hidden' name='id' value='".$d['id']."'>";
                echo "<button name='editar'>Salvar</button> ";
                echo "<a href='gerenciar.php'>Cancelar</a>";
                echo "</td>";

                echo "</form>";
                echo "</tr>";

            } else {

                echo "<tr>";
                echo "<td>".$d['id']."</td>";
                echo "<td>".$d['nome']."</td>";
                echo "<td>".$d['tipo']."</td>";
                echo "<td>".$d['descricao']."</td>";
                echo "<td>R$ ".number_format((float)$d['valor'],2,',','.')."</td>";

                if ($d['status']=="Pago") {
                    echo "<td class='pago'>Pago</td>";
                } else {
                    echo "<td class='pendente'>Pendente</td>";
                }

                echo "<td>";
                echo "<a href='gerenciar.php?edit=".$d['id']."'>Editar</a> | ";
                echo "<a href='actions.php?delete=".$d['id']."'>Excluir</a>";
                echo "</td>";

                echo "</tr>";
            }
        }
        ?>
    </table>

</div>