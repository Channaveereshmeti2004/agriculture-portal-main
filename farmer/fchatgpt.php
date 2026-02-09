<?php
include ('fsession.php');
ini_set('memory_limit', '-1');

if(!isset($_SESSION['farmer_login_user'])){
  header("location: ../index.php");
}

$query4 = "SELECT * FROM farmerlogin WHERE email='$user_check'";
$ses_sq4 = mysqli_query($conn, $query4);
$row4 = mysqli_fetch_assoc($ses_sq4);
$para1 = $row4['farmer_id'];
$para2 = $row4['farmer_name'];
?>

<!DOCTYPE html>
<html>
<?php require ('fheader.php'); ?>


<!-- jQuery Needed for Chatbot -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


<style>

/* ---------------------------- */
/* Main Chat Container */
/* ---------------------------- */
.chat-wrapper {
  height: 85vh;
  margin-top: 30px;
  background: rgba(255,255,255,0.75);
  backdrop-filter: blur(14px);
  border-radius: 18px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.08);
  position: relative;
  overflow: hidden;
  padding: 0;
  border: 1px solid #e5e7eb;
}

/* ---------------------------- */
/* Header */
/* ---------------------------- */
.chat-header {
  background: linear-gradient(135deg, #fda4af, #93c5fd);
  padding: 18px;
  color: white;
  font-weight: 700;
  font-size: 22px;
  display: flex;
  align-items: center;
  gap: 12px;
}

.chat-header img {
  width: 48px;
  height: 48px;
  border-radius: 50%;
}

/* ---------------------------- */
/* Messages Area */
/* ---------------------------- */
.chat-body {
  height: calc(85vh - 140px);
  overflow-y: auto;
  padding: 18px;
}

/* Chat bubbles */
.msg {
  max-width: 75%;
  padding: 12px 16px;
  margin-bottom: 14px;
  border-radius: 18px;
  font-size: 15px;
  line-height: 1.42;
  display: inline-block;
  animation: fadeIn 0.3s ease;
}

.user-msg {
  background: #d1fae5;
  color: #064e3b;
  margin-left: auto;
  border-bottom-right-radius: 4px;
}

.bot-msg {
  background: #e0e7ff;
  color: #1e3a8a;
  margin-right: auto;
  border-bottom-left-radius: 4px;
}

/* Scrollbar */
.chat-body::-webkit-scrollbar {
  width: 6px;
}
.chat-body::-webkit-scrollbar-thumb {
  background: #c7d2fe;
  border-radius: 4px;
}

/* ---------------------------- */
/* Input Box */
/* ---------------------------- */
.chat-input-area {
  position: absolute;
  bottom: 0;
  width: 100%;
  padding: 15px;
  background: rgba(255,255,255,0.85);
  backdrop-filter: blur(10px);
  display: flex;
  gap: 10px;
  border-top: 1px solid #e5e7eb;
}

.chat-input {
  flex-grow: 1;
  padding: 12px 16px;
  border-radius: 25px;
  border: 1px solid #d1d5db;
  font-size: 15px;
}

.chat-btn {
  background: linear-gradient(135deg, #93c5fd, #fda4af);
  border: none;
  padding: 12px 24px;
  color: white;
  border-radius: 25px;
  font-weight: 600;
  cursor: pointer;
  transition: 0.2s ease;
}
.chat-btn:hover {
  transform: scale(1.05);
  box-shadow: 0px 5px 14px rgba(0,0,0,0.15);
}

/* Animation */
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(10px); }
  to { opacity: 1; }
}
</style>

<body class="bg-light">

<div class="container">
  <div class="chat-wrapper">

    <!-- Header -->
    <div class="chat-header">
      <img src="../assets/img/chatbot1.png">
      AI Chat Assistant
    </div>

    <!-- Messages -->
    <div class="chat-body" id="chatbox"></div>

    <!-- Input -->
    <div class="chat-input-area">
      <input type="text" id="userInput" class="chat-input" placeholder="Ask something...">
      <button id="sendButton" class="chat-btn">Send</button>
    </div>

  </div>
</div>

<script>
const apiKey = "AIzaSyAbSYe5K3-uV4BQrd_jeE8BNDVtJAyHcoQ"; 
const chatbox = $("#chatbox");
const userInput = $("#userInput");
const sendButton = $("#sendButton");
let messages = [];

// Send Button Click
sendButton.on("click", sendMessage);

// Enter Key
userInput.on("keydown", (e) => {
  if (e.key === "Enter") sendMessage();
});

function sendMessage() {
  const text = userInput.val().trim();
  if (!text) return;

  // Display user message
  chatbox.append(`<div class="msg user-msg">${text}</div>`);
  chatbox.scrollTop(chatbox.prop("scrollHeight"));

  messages.push({ role: "user", content: text });

  userInput.val("");
  sendButton.text("Thinking...");
  sendButton.prop("disabled", true);

  generateReply(text);
}

function generateReply(text) {
  $.ajax({
    url: "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=" + apiKey,
    method: "POST",
    contentType: "application/json",
    data: JSON.stringify({
      contents: [
        { role: "user", parts: [{ text }] }
      ]
    }),

    success: function(response) {
      let reply = response.candidates[0].content.parts[0].text;

      chatbox.append(`<div class="msg bot-msg">${reply}</div>`);
      chatbox.scrollTop(chatbox.prop("scrollHeight"));

      sendButton.text("Send");
      sendButton.prop("disabled", false);
    },

    error: function(xhr) {
      let err = "⚠️ Error connecting to Gemini API.";
      chatbox.append(`<div class="msg bot-msg">${err}</div>`);
      chatbox.scrollTop(chatbox.prop("scrollHeight"));

      sendButton.text("Send");
      sendButton.prop("disabled", false);
    }
  });
}
</script>

</body>
</html>
