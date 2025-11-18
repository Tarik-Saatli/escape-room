<!DOCTYPE html>
<html lang="nl">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Escape Room</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <div class="container">
    <h1>Welkom</h1>
    <h3 class="h2index">Welkom bij onze escape room! Druk op de knop hieronder om te beginnen.</h3>
    <h3>Je bent een piraat op zoek naar een verloren schat op dit eiland.  
      Maar om de schat te vinden, moet je een reeks raadselachtige vragen beantwoorden die nooit eerder zijn opgelost.  
      Veel succes!</h3>
      <button class="button" onclick="window.location.href='room_1.php';">Klik hier</button>  
      <h2>Voer je teamnaam in</h2>

      <form id="teamForm">
  <input type="text" id="teamNaam" name="teamnaam" placeholder="Teamnaam" required />
  <br />
  <textarea id="leden" name="leden" placeholder="Leden (bv. Jan, Piet, Klaas)" required></textarea>
  <br />
  <button type="submit">Verstuur</button>
</form>

<div id="resultaat"></div>


     
  </div>
</body>

</html>
