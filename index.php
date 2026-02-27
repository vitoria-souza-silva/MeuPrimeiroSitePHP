<!doctype html>
<html lang="pt-br">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1,0">
    <title>Agenda Digital</title>
    <style>
      h1{
        color:black;
      }
      h1 {
        text-shadow: 2px 2px red;
      }
      body{
        background-color: #12bca7;
      }
      h2{
        color: white;
      }
      h2{
        text-decoration-line: underline;
      }

      input[type="submit"]:link, input[type="submit"]:visited {
        background-color: #f44336;
        color: white;
        padding: 14px 25px;
        text-align: center;
        text-decoration: none;
        display: inline-block;
      }

      input[type="submit"]:hover, input[type="submit"]:active {
        background-color: red;
      }
      </style>
  </head>
  <body>
    <?php
  date_default_timezone_set('america/Sao_paulo');
    $arquivo = "agenda.json";
    $tarefas = json_decode(file_get_contents($arquivo),true);

    if($_SERVER["REQUEST_METHOD"] == "POST"){
      $nova_tarefa = $_POST["tarefa"];
      $tarefas[] = [
        "tarefa" => $nova_tarefa,
        "data" => date("d/m/Y H:i:s")
      ];
    }

      file_put_contents($arquivo,json_encode($tarefas, JSON_PRETTY_PRINT));
    $tarefas =json_decode(file_get_contents($arquivo), true);
    ?>
    <h1>Minha lista de tarefas</h1>
     <h1> ✩♬ ₊˚.🎧⋆☾⋆⁺₊✧ </h1>
<h2>hoje é dia<?php echo date('d/m/y');?></h2>
    <h2>agora são<?php echo date('H:i:s');?></h2>

    <br/><br/>
    <form method="post" action="">
      <label for="tarefa">tarefa</label>
      <input type="text" id="tarefa" name="tarefa">
      <input type="submit"value="salvar">
    </form>
    <h2>para hoje temos: </h2>
  </ul>
    <li>
    <p>o que eu tenho que fazer?<?php echo
      htmlspecialchars($tarefas["tarefa"])?></p>
      <p>qunado eu salvei essa tarefa?<?php echo htmlspecialchars($tarefas["data"]);?></p>
    </li>
    </ulz
  </body>
</html>
      