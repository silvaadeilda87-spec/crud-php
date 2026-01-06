<?php
/* ===============================
   MOSTRAR ERROS (TEMPORÁRIO)
   =============================== */
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

/* ===============================
   CONEXÃO
   =============================== */
require __DIR__ . '/config.php';

/* ===============================
   RECEBER ID
   =============================== */
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

/* Se não houver ID válido, volta */
if ($id === false || $id === null) {
    echo "ERRO: ID inválido ou não informado.";
    exit;
}

/* ===============================
   BUSCAR USUÁRIO
   =============================== */
$sql = $pdo->prepare("SELECT id, nome, email FROM usuarios WHERE id = :id");
$sql->bindValue(':id', $id, PDO::PARAM_INT);
$sql->execute();

/* Se não encontrar */
if ($sql->rowCount() === 0) {
    echo "ERRO: Usuário não encontrado.";
    exit;
}

/* Dados do usuário */
$info = $sql->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuário</title>
</head>
<body>

<h1>Editar Usuário</h1>

<form method="POST" action="editar_action.php">

    <input type="hidden" name="id" value="<?= htmlspecialchars($info['id']); ?>">

    <label>
        Nome:<br>
        <input
            type="text"
            name="name"
            value="<?= htmlspecialchars($info['nome']); ?>"
            required
        >
    </label>

    <br><br>

    <label>
        E-mail:<br>
        <input
            type="email"
            name="email"
            value="<?= htmlspecialchars($info['email']); ?>"
            required
        >
    </label>

    <br><br>

    <button type="submit">Salvar Alterações</button>
    <a href="index.php">Cancelar</a>

</form>

</body>
</html>

