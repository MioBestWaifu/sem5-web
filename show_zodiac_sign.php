<?php include('layouts/header.php'); ?>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $data_nascimento = $_POST['data_nascimento'];
    $signos = simplexml_load_file("signos.xml");

    $data_usuario = DateTime::createFromFormat('Y-m-d', $data_nascimento);
    $dia_mes_usuario = $data_usuario->format('d/m');

    $signo_encontrado = null;

    foreach ($signos->signo as $signo) {
        $dataInicio = DateTime::createFromFormat('d/m', (string)$signo->dataInicio);
        $dataFim = DateTime::createFromFormat('d/m', (string)$signo->dataFim);
        $dataAtual = DateTime::createFromFormat('d/m', $dia_mes_usuario);

        if ($dataInicio <= $dataFim) {
            if ($dataAtual >= $dataInicio && $dataAtual <= $dataFim) {
                $signo_encontrado = $signo;
                break;
            }
        } else {
            // Signos que atravessam o ano (Capricórnio)
            if ($dataAtual >= $dataInicio || $dataAtual <= $dataFim) {
                $signo_encontrado = $signo;
                break;
            }
        }
    }
}
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div>
            <div class="card shadow-lg p-4 text-center">
                <?php if ($signo_encontrado): ?>
                    <h1 class="mb-3"><?php echo $signo_encontrado->signoNome; ?></h1>
                    <p><strong>Período:</strong> <?php echo $signo_encontrado->dataInicio; ?> até <?php echo $signo_encontrado->dataFim; ?></p>
                    <p><?php echo $signo_encontrado->descricao; ?></p>
                <?php else: ?>
                    <h2>Signo não encontrado.</h2>
                <?php endif; ?>

                <a href="index.php" class="btn btn-secondary mt-4">Voltar</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>