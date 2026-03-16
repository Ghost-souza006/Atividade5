<?php
$resultado = "";
$jogadorNome = "";
$pcNome = "";
$gif = "";

function comparar($jogador, $pc)
{
    if ($jogador == $pc) {
        return "Empate";
    }

    if (
        ($jogador == 1 && $pc == 3) || // Pedra ganha de Tesoura
        ($jogador == 2 && $pc == 1) || // Papel ganha de Pedra
        ($jogador == 3 && $pc == 2)    // Tesoura ganha de Papel
    ) {
        return "Jogador venceu";
    } else {
        return "Computador venceu";
    }
}

function nomeOpcao($num)
{
    switch ($num) {
        case 1:
            return "Pedra";
        case 2:
            return "Papel";
        case 3:
            return "Tesoura";
    }
}

if (isset($_POST["jogada"])) {

    $jogador = $_POST["jogada"];
    $pc = rand(1, 3);

    $resultado = comparar($jogador, $pc);

    $jogadorNome = nomeOpcao($jogador);
    $pcNome = nomeOpcao($pc);

    if ($resultado == "Jogador venceu") {
        $gif = "https://media1.giphy.com/media/v1.Y2lkPTc5MGI3NjExdXV3MXd3N2FmemFiYXo2YWhiNXF6b2xzeW9zcHEybnh0ajB6bjZ0ZiZlcD12MV9pbnRlcm5hbF9naWZfYnlfaWQmY3Q9Zw/0vcCfc5y3MXCHzpzRw/giphy.gif";
    } elseif ($resultado == "Computador venceu") {
        $gif = "https://media3.giphy.com/media/v1.Y2lkPTc5MGI3NjExaXJ2YjNidm13bzRnYnk3d2d6bW02Nmd2ZmRzbGFtYnRzeWV0bXNhbSZlcD12MV9pbnRlcm5hbF9naWZfYnlfaWQmY3Q9Zw/MDJ9IbxxvDUQM/giphy.gif";
    } else {
        $gif = "https://media3.giphy.com/media/v1.Y2lkPTc5MGI3NjExaXY2ZXo2MzU3dmUyaTdyc3M5cDU4emJmbmpjbHNnYXpiaWZqMXpvYiZlcD12MV9pbnRlcm5hbF9naWZfYnlfaWQmY3Q9Zw/SUX4IOUfjP2JbUOnWF/giphy.gif";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Jo-Ken-Pô</title>
    <link rel="stylesheet" href="style.css">

</head>

<body>

    <div class="container">

        <h1>🎮 Jo-Ken-Pô</h1>

        <form method="POST">

            <button type="submit" name="jogada" value="1">🪨 Pedra</button>
            <button type="submit" name="jogada" value="2">📄 Papel</button>
            <button type="submit" name="jogada" value="3">✂️ Tesoura</button>

        </form>

        <div class="resultado">

            <?php if ($resultado != "") { ?>

                <p><b>Você escolheu:</b> <?php echo $jogadorNome; ?></p>

                <p><b>Computador escolheu:</b> <?php echo $pcNome; ?></p>

                <h2><?php echo $resultado; ?></h2>

                <img src="<?php echo $gif; ?>">

                <br><br>

                <a href="index.php">
                    <button>Jogar novamente</button>
                </a>

            <?php } ?>
            <button onclick="window.location.href='index.php'">Voltar</button>
        </div>

    </div>

</body>

</html>