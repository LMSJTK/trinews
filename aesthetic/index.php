<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Design Mood Player</title>
    <link rel="stylesheet" href="styles.css">
    <script src="https://use.fontawesome.com/releases/v5.15.1/js/all.js" data-auto-replace-svg="nest"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/codemirror.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/codemirror.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/mode/htmlmixed/htmlmixed.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/mode/css/css.min.js"></script>
</head>
<body>
    <div id="overlay"></div>
<div id="brick-wall" style="display: none;" class="brick-wall" style="max-width: 800px;"></div>
<div id="loading-message" style="display: none; position: fixed; right: 0; top: 0; transform: translate(0, -50%); color: white; font-weight: bold; padding: 1em; box-shadow: -2px 0 10px rgba(0, 0, 0, 0.3);">
    <h1>Preparing initial site aesthetic for refinement...</h1>
    <img src="dang/aesthetic_logo.jpg" style="max-width: 60%;"></img>
</div>
<div id="phase-two" style="height: 1000px; width: 100%;">
  <div id="code-preview-edit" style="height: 70%;">
    <div id="editor-container" class="hide-editor" style="height: 100%; width: 19%; float: left;"></div>
    <iframe id="live-preview" style="height: 100%; width: 80%; float: right;"></iframe>
  </div>
  <div id="chat-container" style="height: 30%;">
    <div id="chat-history"></div>
    <form id="chat-form" onsubmit="sendMessage(event)">
        <input type="text" id="chat-input" autocomplete="off" placeholder="Type your message" required />
        <button type="submit">Send</button>
        <button id="toggle-editor-btn">Toggle Code Editor</button>
    </form>
  </div>
</div>
      <div id="app">
        <div id="image-display"></div>
        <button id="like-button"><i class="fas fa-thumbs-up"></i></button>
        <button id="dislike-button"><i class="fas fa-thumbs-down"></i></button>

<div id="audio-controls" class="custom-controls">
        <button id="play-pause-btn"><i class="fas fa-play"></i></button>
        <div id="playbar-container">
            <div id="playbar" style="width: 0%;"></div>
        </div>
    </div>
    <!-- Hidden native audio player -->
    <audio id="audio-player" style="display:none;">
        <source src="WadAlnuba.mp3" type="audio/mp3">
        Your browser does not support the audio element.
    </audio>
</div>

      </div>
    </div>
<script
  src="https://code.jquery.com/jquery-3.7.1.min.js"
  integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo="
  crossorigin="anonymous"></script>
    <script src="scripts.js"></script>
</body>
</html>
