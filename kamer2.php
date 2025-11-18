<?php
require_once('dbcon.php');

try {
  $sQuery = "SELECT * FROM question WHERE roomid = 2 ORDER BY RAND() LIMIT 4";
  $oStmt = $db_connection->prepare($sQuery);
  $oStmt->execute();
  
  // Haal alle resultaten op als een array
  $questions = $oStmt->fetchAll(PDO::FETCH_ASSOC);
} 
catch (PDOException $e) {
  die("Databasefout: " . $e->getMessage());
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Escape Room 2</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
<?php include 'hints-button2.php'; ?>
  <div class="container container-room2">
    <?php if (!empty($questions)) : ?>
      <?php foreach ($questions as $index => $question) : ?>
        <div class="box box<?php echo $index + 1; ?>" onclick="openModal(<?php echo $index; ?>)" 
          data-index="<?php echo $index; ?>"
          data-question="<?php echo htmlspecialchars($question['question']); ?>"
          data-answer="<?php echo htmlspecialchars($question['answer']); ?>">
        </div>
      <?php endforeach; ?>
    <?php else : ?>
      <p>Geen vragen gevonden voor deze kamer.</p>
    <?php endif; ?>
  </div>
  
  <section class="overlay" id="overlay" onclick="closeModal()"></section>
  
  <section class="modal" id="modal">
    <h2>Escape Room Vraag</h2>
    <p id="question"></p>
    <input type="text" id="answer" placeholder="Typ je antwoord">
    <button onclick="checkAnswer()">Verzenden</button>
    <p id="feedback"></p>
  </section>

  <a href="hintspagina.php" class="knop">Hintspagina</a>

  <script src="app.js"></script>

</body>

</html>
