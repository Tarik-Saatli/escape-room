<?php
require_once('dbcon.php');

try {
  $sQuery = "SELECT * FROM question WHERE roomid = 3 ORDER BY RAND() LIMIT 4";
  $oStmt = $db_connection->prepare($sQuery);
  $oStmt->execute();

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
    <title>Room 3</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="container-room3">
<?php include 'hints-button3.php'; ?>
  <div>
    <?php if (!empty($questions)) : ?>
      <?php foreach ($questions as $index => $question) : ?>
        <div class="box box<?php echo $index; ?>" onclick="openModal(<?php echo $index; ?>)" 
             data-index="<?php echo $index; ?>"
             data-question="<?php echo htmlspecialchars($question['question']); ?>"
             data-answer="<?php echo htmlspecialchars($question['answer']); ?>">
        </div>
      <?php endforeach; ?>
    <?php else : ?>
     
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
 

  <script src="app.js"></script>


</body>
</html>
