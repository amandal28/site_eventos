<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../CSS/style.css">
    <title>Cadastrar Evento</title>
</head>
<body>
    
 <form class="form-container" method="post">

 <label for="nome">Nome do Evento: </label>
 <input type="text" name="nome" required><br><br>

 <label for="descricao">Descrição: </label>
 <input type="text" name="descricao" required><br><br>

 <label for="data">Data: </label>
 <input type="date" name="data" required><br><br>

 <label for="horario">Horário: </label>
 <input type="time" name="horario" required><br><br>

 <label for="local">Local: </label>
 <input type="text" name="local" required><br><br>

 <label for="max_participante">Número máximo de participantes: </label>
 <input type="number" name="max_participante" required><br><br>

 <input type="submit" value="enviar">

 </form>

</body>
</html>

<?php

require_once "C:/Turma2/xampp/htdocs/Eventos/mvc/DB/Database.php";
require_once "C:/Turma2/xampp/htdocs/Eventos/mvc/Controller/EventoController.php";

$EventoController = new EventoController ($pdo);


if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $nome = $_POST['nome'];
    $descricao = $_POST['descricao'];
    $data = $_POST['data'];
    $horario = $_POST['horario'];
    $local = $_POST['local'];
    $max_participante = $_POST['max_participante'];
    var_dump($_POST);
  
    $EventoController -> cadastrarEvento($nome,$descricao,$data,$horario,$local, $max_participante);
    header('Location: ../../index.php');
  
  }


?>