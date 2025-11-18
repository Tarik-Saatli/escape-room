// Keep track of correctly answered questions
let answeredQuestions = new Set();
let correctAnswersCount = 0;

// Function to open the modal and display the question
function openModal(index) {
  let box = document.querySelector(`.box[data-index='${index}']`);
  let questionText = box.dataset.question;
  let correctAnswer = box.dataset.answer;

  document.getElementById('question').innerText = questionText;
  document.getElementById('modal').dataset.answer = correctAnswer;
  document.getElementById('modal').dataset.index = index; // Store index
  document.getElementById('answer').value = '';

  document.getElementById('overlay').style.display = 'block';
  document.getElementById('modal').style.display = 'block';
}

// Function to close the modal
function closeModal() {
  document.getElementById('overlay').style.display = 'none';
  document.getElementById('modal').style.display = 'none';
  document.getElementById('feedback').innerText = '';
}

// Function to check the answer
function checkAnswer() {
  let userAnswer = document.getElementById('answer').value.trim();
  let correctAnswer = document.getElementById('modal').dataset.answer;
  let feedback = document.getElementById('feedback');
  let currentIndex = document.getElementById('modal').dataset.index;

  if (userAnswer.toLowerCase() === correctAnswer.toLowerCase()) {
    feedback.innerText = 'Correct! Goed gedaan!';
    feedback.style.color = 'green';

    if (!answeredQuestions.has(currentIndex)) {
      answeredQuestions.add(currentIndex);
      correctAnswersCount++;
    }

    setTimeout(() => {
      closeModal();

      if (correctAnswersCount === 3) {
        goToNextRoom();
      }
    }, 1000);
  } else {
    feedback.innerText = 'Fout, probeer opnieuw!';
    feedback.style.color = 'red';
  }

  // Redirect to the next room when all answers are correct
  if (window.location.href.includes("kamer2.php") && correctAnswersCount === 3) {
    document.location = "room3.php";
  }

  if (window.location.href.includes("room_1.php") && correctAnswersCount === 3) {
    document.location = "kamer2.php";
  }
}

// Function to determine the next room
function goToNextRoom() {
  let currentRoom = window.location.pathname;

  if (currentRoom.includes("room_1.php")) {
    window.location.href = "kamer2.php";
  } else if (currentRoom.includes("kamer2.php")) {
    window.location.href = "room3.php";
  } else if (currentRoom.includes("room3.php")) {
    window.location.href = "resultatenpagina.php";
  }
}

// Function to toggle hint
function toggleHint() {
  const popup = document.getElementById("hintPopup");
  popup.style.display = (popup.style.display === "block") ? "none" : "block";
}

// Timer logic
let totalSeconds = 120;
let timerInterval;

function updateTimer() {
  const minutes = Math.floor(totalSeconds / 60);
  const seconds = totalSeconds % 60;

  document.getElementById('timer').textContent =
    String(minutes).padStart(2, '0') + ":" + String(seconds).padStart(2, '0');

  if (totalSeconds > 0) {
    totalSeconds--;
  } else {
    clearInterval(timerInterval);
    alert("Tijd is om!");
  }
}

// Start timer
timerInterval = setInterval(updateTimer, 1000);

// Handle team form submission
document.getElementById('teamForm').addEventListener('submit', function(e) {
  e.preventDefault();

  const teamnaam = document.getElementById('teamNaam').value.trim();
  const leden = document.getElementById('leden').value.trim();
  const resultaatDiv = document.getElementById('resultaat');

  if (teamnaam === "" || leden === "") {
    resultaatDiv.textContent = "⚠️ Vul zowel teamnaam als leden in!";
    return;
  }

  // Display the teamnaam on the page
  resultaatDiv.innerHTML = `Teamnaam: <strong>${teamnaam}</strong><br>Leden: ${leden}`;

  // Send data to the server
  const formData = new FormData();
  formData.append('teamnaam', teamnaam);
  formData.append('leden', leden);

  fetch('save_team.php', {
    method: 'POST',
    body: formData
  })
  .then(res => res.text())
  .then(data => {
    document.getElementById('resultaat').innerHTML = data;
    document.getElementById('teamForm').reset();
  })
  .catch(err => {
    document.getElementById('resultaat').innerHTML = '❌ Fout bij versturen.';
    console.error(err);
  });
});

// Open and close the popup (for additional hints)
document.addEventListener("DOMContentLoaded", function () {
  const popupButton = document.getElementById("popupButton");
  const popup = document.getElementById("popup");
  const close = document.querySelector(".close");

  if (popupButton && popup && close) {
    popupButton.addEventListener("click", function () {
      popup.style.display = "block";
    });

    close.addEventListener("click", function () {
      popup.style.display = "none";
    });

    window.addEventListener("click", function (event) {
      if (event.target === popup) {
        popup.style.display = "none";
      }
    });
  }
});
