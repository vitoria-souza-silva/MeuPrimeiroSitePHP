<!doctype html>
<html lang="pt-br">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1,0">
    <title>Agenda Digital</title>
    <style>
      body{
        background-color: #12bca7;
      }
      </style>
  </head>
  <body>
    <?php
    date_default_timezone_set('America/Sao_paulo');
     $tarefas="nada por enquanto...";
    if($_SERVER["REQUEST_METHOD"]=="POST"){
      $tarefas = $_POSTER["tarefas"];
    }
    ?>
    <h1>Minha lista de tarefas</h1>
<h2>hoje é dia<?php echo date('d/m/y');?></h2>
    <h2>agora são<?php echo date('H:i:s');?></h2>

    <br/><br/>
    <form method="post" action="">
      <label for="tarefa">tarefa</label>
      <input type="text" id="tarefa" name="tarefa">
      <input type="submit"value="salvar">
    </form>
    <h2>para hoje temos: </h2>
    <p><?php echo $tarefas; ?></p>
  </body>
</html>
      