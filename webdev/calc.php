<?php
session_start();
//echo $_SESSION['name'];
if(!isset($_SESSION['name'])) {
  echo("<h2>Вы не вошли в аккаунт! <br /> Через 3 секунды вы будете перенаправлены на страницу логина</h2> <br />");
  echo("<a href='login.html'>Войти в аккаунт</a>");
  // Правильный вариант
  //header('Location: login.html');
  // Ещё одинн способ
  echo("<meta http-equiv='refresh' content='3; url=login.html'></meta>");
  die();
}
?>
<!doctype html>
<html lang="ru">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Калькулятор</title>
    <style>
      label {
        font-size: 18px;
        text-align: right;
        width: 90%;
      }
      input {
        width: 90%;
        margin-bottom: 10px;
        background-color: bisque;
        border: 1px black solid;
        padding-block: 5px;
      }
      .number {
      }
      #Z {
        background-color: gray;
        cursor: not-allowed;
        border: 1px black solid;
        opacity: 0.5;
      }
      .field {
        display: flex;
        flex-direction: column;
        width: 200px;
      }
      button {
        width: 180px;
        padding: 5px;
        background-color: beige;
        border: none;
        border-radius: 5px;
        cursor: pointer;
      }
      .controls {
        display: flex;
        gap: 10px;
        margin-bottom: 15px;
      }
    </style>
    <script>
      function calculateSum() {
        let X = parseFloat(document.getElementById("X").value);
        let Y = parseFloat(document.getElementById("Y").value);
        let Z = X + Y;
        document.getElementById("Z").value = Z;
      }
      function calсulateDiff() {
        let X = parseFloat(document.getElementById("X").value);
        let Y = parseFloat(document.getElementById("Y").value);
        let Z = X - Y;
        document.getElementById("Z").value = Z;
      }
      function calсulateMult() {
        let X = parseFloat(document.getElementById("X").value);
        let Y = parseFloat(document.getElementById("Y").value);
        let Z = X * Y;
        document.getElementById("Z").value = Z;
      }
    </script>
  </head>
  <body>
    <a href='logout.php'>Выйти из системы</a>
    <h1>Калькулятор</h1>
    <div class="field">
      <label for="X">X</label>
      <input class="number" id="X" />
    </div>
    <div class="field">
      <label for="Y">Y</label>
      <input class="number" id="Y" />
    </div>
    <div class="controls">
      <button onclick="calculateSum()">+</button>
      <button onclick="calсulateDiff()">-</button>
      <button onclick="calсulateMult()">*</button>
    </div>
    <div class="field">
      <label for="Z">Z</label>
      <input id="Z" />
    </div>
  </body>
</html>