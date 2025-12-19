<?php
require_once "../../includes/config.inc.php";
require_once "../../includes/validacao.inc.php";


$usuario = $_SESSION['user_nome'];
$email = $_SESSION['user_email'];
$idUser = $_SESSION['user_id'];
?>


<form action="diario_processa.php" method="post" enctype="multipart/form-data">


<label>Usuário</label>
<input type="text" value="<?= $usuario ?>" disabled>
<input type="hidden" name="usuario_id" value="<?= $idUser ?>">


<label>Data</label>
<input type="date" name="data_registro" required>


<label>Atividade (modelo Excel)</label>
<input type="text" name="campo_1" required>


<label>Descrição</label>
<textarea name="campo_2"></textarea>


<label>Imagem</label>
<input type="file" name="imagem">


<button type="submit">Protocolar</button>
</form>