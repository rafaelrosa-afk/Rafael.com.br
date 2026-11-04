<?php
session_start();
date_default_timezone_set('America/Sao_Paulo');

if (!isset($_SESSION["ganhadores"])) {
    $_SESSION["ganhadores"] = array();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sorteio de Rifa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Sortear Rifa</h1>

    <form method="post">
        <input type="text" name="premio" placeholder="Digite o prêmio..." required>
        <button type="submit">Sortear</button>
    </form>

    <?php
    if (isset($_POST["premio"]) && !empty(trim($_POST["premio"]))) {
        $premio = htmlspecialchars($_POST["premio"]);

        if (count($_SESSION["ganhadores"]) >= 100) {
            echo "<div class='alerta'><h2>Todas as rifas já foram sorteadas!</h2></div>";
        } else {
            
            do {
                $numero = rand(1, 100);
            } while (isset($_SESSION["ganhadores"][$numero]));

            $_SESSION["ganhadores"][$numero] = $premio;

            echo "<div class='resultado'>";
            echo "<h3>Prêmio: $premio</h3>";
            echo "<h3>Rifa premiada: N° $numero</h3>";
            echo "</div>";
        }
    }
    ?>

    <p class="data-hora">Data e hora: <?php echo date("d/m/Y H:i:s"); ?></p>

    <h2>Ganhadores do sorteio</h2>
    <table>
        <thead>
            <tr>
                <th>Rifa</th>
                <th>Prêmio</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (empty($_SESSION["ganhadores"])) {
                echo "<tr><td colspan='2' style='text-align:center;'>Nenhum sorteio realizado ainda.</td></tr>";
            } else {
                foreach ($_SESSION["ganhadores"] as $rifa => $premio) {
                    echo "<tr><td><strong>#$rifa</strong></td><td>$premio</td></tr>";
                }
            }
            ?>
        </tbody>
    </table>

</body>
</html>