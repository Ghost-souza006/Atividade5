<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerador de Rifas</title>
    <link rel="stylesheet" href="Gerador.css">
</head>

<body>

    <h1>Gerador de Rifas 🎟️</h1>



    <?php

    $bilhetes = [];
    $titulo = "";
    $premio = "";
    $valor = "";
    $data = "";
    $qtd = 0;

    if (isset($_POST["quantidade"])) {

        $qtd = intval($_POST["quantidade"]);
        $titulo = $_POST["titulo"];
        $premio = $_POST["premio"];
        $valor = $_POST["valor"];
        $data = $_POST["data"];

        for ($i = 1; $i <= $qtd; $i++) {
            $bilhetes[] = str_pad($i, 3, "0", STR_PAD_LEFT);
        }
    }

    ?>

    <div class="container">

        <form method="POST">

            <input type="text" name="titulo" placeholder="Título da rifa" required>

            <input type="text" name="premio" placeholder="Nome do prêmio" required>

            <input type="number" name="valor" placeholder="Valor do bilhete (R$)" required>

            <input type="date" name="data" required>

            <input type="number" name="quantidade" placeholder="Quantidade de bilhetes" required>

            <button type="submit">Gerar Bilhetes</button>

        </form>

        <?php if ($qtd > 0) { ?>

            <div class="info">

                <h2><?php echo $titulo; ?></h2>

                <p><b>Prêmio:</b> <?php echo $premio; ?></p>

                <p><b>Valor:</b> R$ <?php echo $valor; ?></p>

                <p><b>Data do sorteio:</b> <?php echo date("d/m/Y", strtotime($data)); ?></p>

            </div>

            <div class="bilhetes">

                <?php foreach ($bilhetes as $b) { ?>

                    <div class="bilhete">

                        <h3><?php echo $titulo; ?></h3>

                        <p>Prêmio: <?php echo $premio; ?></p>

                        <p>Data: <?php echo date("d/m/Y", strtotime($data)); ?></p>

                        <div class="numero"><?php echo $b; ?></div>

                        <p>Valor: R$ <?php echo $valor; ?></p>

                    </div>

                <?php } ?>

            </div>

            <br>

            <button class="imprimir" onclick="window.print()">🖨️ Imprimir</button>

        <?php } ?>

    </div>

</body>

</html>