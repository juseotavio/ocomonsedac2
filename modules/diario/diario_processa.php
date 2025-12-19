<?php
// sempre chamar config do Ocomon
require_once "../../includes/config.inc.php";

// conexão (o Ocomon normalmente já tem $conn ou $link)
$conn = $link ?? $conn;

// 1️⃣ BUSCA O ÚLTIMO PROTOCOLO
$sql = "SELECT MAX(protocolo) AS ultimo FROM ocomon_diario";
$res = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($res);

// se não existir nenhum ainda, começa em 1
$protocolo = ($row['ultimo'] ?? 0) + 1;

// 2️⃣ PEGA DADOS DO FORMULÁRIO
$usuario_id    = $_POST['usuario_id'];
$data_registro = $_POST['data_registro'];
$campo_1       = $_POST['campo_1'] ?? null;
$campo_2       = $_POST['campo_2'] ?? null;

// 3️⃣ INSERE NO BANCO
$sqlInsert = "
INSERT INTO ocomon_diario
(protocolo, usuario_id, data_registro, campo_1, campo_2)
VALUES
(?, ?, ?, ?, ?)
";

$stmt = mysqli_prepare($conn, $sqlInsert);
mysqli_stmt_bind_param(
    $stmt,
    'iisss',
    $protocolo,
    $usuario_id,
    $data_registro,
    $campo_1,
    $campo_2
);

mysqli_stmt_execute($stmt);

// 4️⃣ GUARDA O PROTOCOLO PARA OS PRÓXIMOS PASSOS
$_SESSION['protocolo_diario'] = $protocolo;

// depois disso:
// → gerar PDF
// → enviar e-mail
// (entraremos nisso no próximo passo)

echo "Protocolo gerado: Diária " . str_pad($protocolo, 3, '0', STR_PAD_LEFT);
