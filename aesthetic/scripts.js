// Define the audioPlayer variable at the top level so it's globally accessible
const audioPlayer = document.getElementById('audio-player');
let userPreferences = [];
let currentImage = null;
const imageDisplay = document.getElementById('image-display');
var editor;

const openAIKey = 'SECRETSECRET'; // Make sure to keep this key secret and secure
const promptIntro = "You are a coding bot who writes great code.\n You design beautiful modern websites. \n The following is a list of aesthetic qualities with user reactions indicating 'like' or 'dislike'. Please generate a website template using HTML and CSS that correlates with the preferred aesthetic qualities and avoids the disliked ones.\n You can use jquery, bootstrap, fontawesome, charts.js, and whatever else you might need to achieve the goal if you want to include some CDNs.\nRespond with a beautiful template correlating with the aesthetic sensibilities of the user.\nTry to use complimentary colors, triads, etc unelss the customer preferences suggest otherwise. If the customer requests randomness or chaos, feel free to make the colors a little more chaotic. \n Data:\n";

// Ensure that you're running this code once the DOM is fully constructed
document.addEventListener('DOMContentLoaded', (event) => {
    const likeButton = document.getElementById('like-button');
    const dislikeButton = document.getElementById('dislike-button');

    document.addEventListener('keydown', (event) => {
        if (event.keyCode === 38) {
            // Up Arrow functionality
            const imageBaseName = extractBaseName(currentImage);
            userPreferences.push({ image: imageBaseName, reaction: 'like' });
        } else if (event.keyCode === 40) {
            // X key functionality
            const imageBaseName = extractBaseName(currentImage);
            userPreferences.push({ image: imageBaseName, reaction: 'dislike' });
        }
    });

    likeButton.addEventListener('click', () => {
        // Remove the directory prefix and the file extension from currentImage
        const imageBaseName = extractBaseName(currentImage);
        userPreferences.push({ image: imageBaseName, reaction: 'like' });
    });

    dislikeButton.addEventListener('click', () => {
        // Remove the directory prefix and the file extension from currentImage
        const imageBaseName = extractBaseName(currentImage);
        userPreferences.push({ image: imageBaseName, reaction: 'dislike' });
    });
    audioPlayer.onended = () => {
	   transitionToEditor(); 
    };

    // Event listener for custom playbar updates
    document.getElementById('playbar-container').addEventListener('click', function (e) {
        const clickPosition = (e.pageX - this.offsetLeft) / this.offsetWidth;
        const clickTime = clickPosition * audioPlayer.duration;
        audioPlayer.currentTime = clickTime;
    });

    // Now referencing the global audioPlayer
    audioPlayer.addEventListener('timeupdate', () => {
        let percentage = Math.floor((100 / audioPlayer.duration) * audioPlayer.currentTime);
        playbar.style.width = `${percentage}%`;
    });
});

const songDuration = 273; // Duration of the song in seconds
const bpm = 180; // Beats per minute of the song
const beatsPerImage = 15; // Number of beats each image should be displayed for
const beatDuration = 60000 / bpm; // Duration of one beat in milliseconds
const imageDuration = beatDuration * beatsPerImage; // Duration of each image in milliseconds
const totalImages = Math.floor(songDuration / (imageDuration / 1000)); // Total number of images

// Assuming you have an array of image URLs
const imageUrls = [
'dang/aesthetic_logo.jpg',
'dang/alignment.jpg',
'dang/angularity.jpg',
'dang/anomaly.jpg',
'dang/balance.jpg',
'dang/chaos.jpg',
'dang/color.jpg',
'dang/complexity.jpg',
'dang/composition.jpg',
'dang/continuity.jpg',
'dang/contrast.jpg',
'dang/curvature.jpg',
'dang/darktheme.jpg',
'dang/depth.jpg',
'dang/desaturation.jpg',
'dang/direction.jpg',
'dang/discontinuity.jpg',
'dang/dominance.jpg',
'dang/domination.jpg',
'dang/emphasis.jpg',
'dang/force.jpg',
'dang/framing.jpg',
'dang/grid.jpg',
'dang/harmony.jpg',
'dang/instability.jpg',
'dang/line.jpg',
'dang/modularity.jpg',
'dang/movement.jpg',
'dang/negativespace.jpg',
'dang/order.jpg',
'dang/proportion.jpg',
'dang/randomness.jpg',
'dang/relaxation.jpg',
'dang/repetition.jpg',
'dang/rythem.jpg',
'dang/saturation.jpg',
'dang/scale.jpg',
'dang/shape.jpg',
'dang/space.jpg',
'dang/stability.jpg',
'dang/subordination.jpg',
'dang/symmetry.jpg',
'dang/tension.jpg',
'dang/texture.jpg',
'dang/transparency.jpg',
'dang/typography.jpg',
'dang/unity.jpg',
'dang/value.jpg',
'dang/variety.jpg'
];

    // Initialize the currentImage with the first image URL if available
    if(imageUrls.length > 0) {
        currentImage = imageUrls[0];
        imageDisplay.style.backgroundImage = `url('${currentImage}')`;
    }


let currentImageIndex = 0;

    document.getElementById('toggle-editor-btn').addEventListener('click', function() {
    event.preventDefault();
    const previewlive = document.getElementById('live-preview');
    var editorContainer = document.getElementById('editor-container');
    editorContainer.classList.toggle('hide-editor');
    previewlive.classList.toggle('editor-hidden');
});

function transitionToEditor() {
	const slider = document.getElementById('app');
        const overlay = document.getElementById('overlay');
        overlay.style.display = 'none';
        slider.classList.add('slide-out-left'); // CSS class handling the left slide-out animation
        slider.addEventListener('animationend', () => slider.remove());
    // Display and slide in the loading message
    const loadingMessage = document.getElementById('loading-message');
    loadingMessage.style.display = 'block';  // Make it visible
    const brickWall = document.getElementById('brick-wall');
    brickWall.style.display = 'block';  // Make it visible
    loadingMessage.classList.add('slide-in-right'); // Start the slide-in animation
    const uniqueImages = Array.from(new Set(userPreferences.map(pref => pref.image)));
    buildBrickWall(uniqueImages);
    generateDesign(userPreferences).then(() => {
      // Remove the loading message after the editor is set up
      loadingMessage.classList.remove('slide-in-right');
      loadingMessage.classList.add('slide-out-left'); // Start the slide-in animation
      loadingMessage.addEventListener('animationend', () => loadingMessage.remove());
      loadingMessage.style.display = 'none';
    });
    //showCodeEditorWithLivePreview();

    // You may want to chain this with promises or use async/await to determine when the editor is ready
    // and then hide or remove the loading message accordingly.
}

function showCodeEditorWithLivePreview(initialHtml = '', initialCss = '') {
    // Create an editor element
    const editorcontainer = document.getElementById('editor-container');
    const previewlive = document.getElementById('live-preview');
    const chatbox = document.getElementById('chat-container');
    editorcontainer.style.display = 'block';
    previewlive.style.display = 'block';
    chatbox.style.display = 'block';
    editor = CodeMirror(document.getElementById('editor-container'), {
        value: '<!-- Add your initial HTML here -->\n\n<style>\n  /* Add your initial CSS here */\n</style>' + initialHtml + '\n\n<style>\n' + initialCss + '\n</style>',
        mode: 'htmlmixed', // Mode for HTML, including HTML, CSS, JavaScript
        lineNumbers: true, // Show line numbers
        theme: 'default', // CodeMirror theme, many other themes available
        lineWrapping: true, // Wrap lines that are too long
    });

    // Function to update the preview when the content of the editor changes
    editor.on('change', function(cm) {
        // Grab the content of the editor
        var codeContent = cm.getValue();

//    var code = editor.getValue(); // Get the current content of the editor
        // Post the content into the iframe
        var previewFrame = document.getElementById('live-preview');
        var preview = previewFrame.contentDocument || previewFrame.contentWindow.document;
        preview.open();
        preview.write(codeContent);
        preview.close();
    });

    // Optional: Immediately invoke the change handler to load the initial content
    editor.setValue(editor.getValue());
}


function extractTextSections(generatedContent) {
    // Split the entire content by lines
    const lines = generatedContent.split('\n');
    let extractedText = '';
    let isCodeBlock = false;

    for (const line of lines) {
        // Check if the line starts with triple backticks (with optional language identifier)
        if (/^```(\w+)?$/.test(line.trim())) {
            isCodeBlock = !isCodeBlock;
            continue;
        }
        // If we're not inside a code block, append the line to extractedText
        if (!isCodeBlock) {
            extractedText += line + '\n';
        }
    }

    // Trim whitespace from the resulting text
    extractedText = extractedText.trim();
    
    // Return the extracted text content
    return extractedText;
}

/*function extractTextSections(generatedContent) {
    // Split the entire content by lines
    const lines = generatedContent.split('\n');
    let extractedText = '';
    let isCodeBlock = false;

    for (const line of lines) {
        // Toggle the isCodeBlock flag if we encounter triple backticks
        if (line.trim() === '```') {
            isCodeBlock = !isCodeBlock;
            continue;
        }
        // If we're not inside a code block, append the line to extractedText
        if (!isCodeBlock) {
            extractedText += line + '\n';
        }
    }

    // Trim whitespace from the resulting text
    extractedText = extractedText.trim();
    
    // Return the extracted text content
    return extractedText;
} 
*/

function buildBrickWall(uniqueImages) {
    const wall = document.getElementById('brick-wall');
    const brickWidth = 100; // The width of your bricks (must be consistent with CSS)
    const brickHeight = 100; // The height of your bricks (must be consistent with CSS)
    const wallWidth = wall.offsetWidth; // The width of the wall container
    const bricksPerRow = Math.floor(wallWidth / brickWidth); // Number of bricks that can fit per row
    
    // Make sure `wall` is empty before populating it
    wall.innerHTML = '';

    // Helper function to get unique indexes for images previously liked multiple times
    const uniqueIndexes = getUniqueIndexes(uniqueImages);

    uniqueImages.forEach((imageSrc, index) => {
        const rowIndex = Math.floor(uniqueIndexes[index] / bricksPerRow);
        const columnIndex = uniqueIndexes[index] % bricksPerRow;

        // Calculate offsets for even rows
        const offsetX = (rowIndex % 2) * (brickWidth / 2);
        const positionX = columnIndex * brickWidth + offsetX;
        const positionY = rowIndex * brickHeight;

        // Create brick element and add styles
        const brick = document.createElement('div');
        brick.classList.add('brick');
        brick.style.left = `${positionX}px`; // Set horizontal position
        brick.style.top = `-150px`; // Temporarily off-screen

        // Append image to brick
        const img = document.createElement('img');
        img.src = `dang/${imageSrc}.jpg`; // Add the path to the image source
        img.alt = 'Brick Image';
        brick.appendChild(img);

        // Append the brick to the wall
        wall.appendChild(brick);

        // Animate the bricks falling into place
        setTimeout(() => {
            brick.style.top = `${positionY}px`; // Set final vertical position
            brick.classList.add('fall-in-place'); // Start the animation
        }, 100 * index); // Stagger the animation with a slight delay between bricks
    });
}

// Helper function to get unique indexes based on the original order
function getUniqueIndexes(items) {
    const uniqueItems = [...new Set(items)];
    return items.map(item => uniqueItems.indexOf(item));
}

function requestAestheticDesignQuestions(textSummary, userPreferences) {
    const preferencesText = userPreferences.map(preference => `${preference.image}: ${preference.reaction}`).join('\n');

    const fullPrompt = `You are an expert in aesthetics and design. You have an uncanny ability to craft insightful questions to help solidify design concepts from raw ideas. \n You are helping to refine a design. \nBased on the following project summary and user preferences, please ask betwen 3 and 5 clarifying questions one at a time to help refine the site's aesthetic design. \n In your first response ask only question 1. YOu will then wait for user input and you will answer any questions they may have about question 1. Once they have sufficiently answered question 1 such that you feel you understand their vision for that piece, move on to question 2 and so on. Be sure to give examples of aesthetically pleasing answers to each question. Choices from experts help people narrow down difficult decisions. For example, if you ask about color scheme, give several examples of color schemes and explain how each conveys something particular. A summary from their web design template builder as well as a series of user aesthetic preferences will follow. \n\nSummary:\n${textSummary}\n\nUser Preferences:\n${preferencesText}`;
console.log(fullPrompt);
    const data = {
        model: 'gpt-4-1106-preview',        
	messages: [{ role: 'system', content: fullPrompt}],
        temperature: 1,
        max_tokens: 800,
        top_p: 1,
        frequency_penalty: 0,
        presence_penalty: 0
    };
    $.ajax({ 
        type: 'POST',
        url: 'https://api.openai.com/v1/chat/completions',
        headers: {
            'Content-Type': 'application/json',
            'Authorization': 'Bearer ' + openAIKey
        },
        data: JSON.stringify(data),
        success: function(response) {
            const botResponse = response.choices[0].message.content;
	    const formattedResponse = formatDesignerQuestions(botResponse);
	    appendMessageToChatHistory('AestheticDesigner', formattedResponse);
	},
        error: function(error) {
            console.error('Error calling OpenAI API:', error);
		reject(error); // Reject the promise if there's an error
        }
    });
}

function formatDesignerQuestions(response) {
    // Regular expression that matches numbers followed by a period and a space
    // The regex captures the number as a group for reinsertion after the newline
    // The "g" flag is for global search, to replace all occurrences in the response string
    const questionRegex = /(\d+)\. /g;
    // Replace the found patterns with two newlines followed by the original number and period
    const formattedResponse = response.replace(questionRegex, '<br />$1. ');

    // Additionally, if you want to ensure a newline at the start (before question 1), do this:
    const finalResponse = formattedResponse.trim().replace(/^1\. /, '<br />1. ');

    return finalResponse;
}

function updateLivePreview() {
    var code = editor.getValue(); // Get the current content of the editor
    var previewFrame = document.getElementById('live-preview');
    var preview = previewFrame.contentDocument || previewFrame.contentWindow.document;
    
    preview.open();
    preview.write(code);
    preview.close();
}

//editor.on('change', updateLivePreview);

function finalizeDesign(finalizedContent) {
    // Call the specialized AI for web design, pass it the content for final review
    // Adjust the content based on AI feedback
}

function refineDesign(conversationData) {
    // Generate new images and text content based on the latest conversation
    // Update the editor and live preview with new content from the bots
}

// Setup chat interface for bot interaction
function setupBotChat() {
   // Functionality related to bot chat goes here
   // When chat completes, trigger refineDesign
}


function sendMessage(event) {
    event.preventDefault();
    const chatInput = document.getElementById('chat-input');
    const message = chatInput.value;
    chatInput.value = '';

    appendMessageToChatHistory('user', message); // Append the user's message to the chat history

    // Send the message to the server and wait for a response
    // Use WebSocket or AJAX to send the message and then handle response in the callback
}

function appendMessageToChatHistory(sender, message) {
    const history = document.getElementById('chat-history');
    const messageDiv = document.createElement('div');
    var senderclass = 'user';
if(sender != 'user') {
	senderclass='bot';
}
    const messageType = senderclass + "-message";
    // Add styling or classes to messageDiv as needed
    messageDiv.classList.add(messageType); 
    messageDiv.innerHTML = `<strong>${sender}:</strong> ${message}`;
    history.appendChild(messageDiv);
    history.scrollTop = history.scrollHeight; // Auto-scroll to the latest message
}

function generateDesign(userPreferences) {
 return new Promise((resolve, reject) => {
 let feedback = userPreferences.map(preference => `${preference.image}: ${preference.reaction}`).join(", ");
    // Create the full prompt for OpenAI
    let prompt = `${promptIntro}\n${feedback}\n`;
	
    const data = {
        model: 'gpt-4-1106-preview',
        messages: [{ role: 'system', content: prompt}],
        temperature: 1,
        max_tokens: 4095,
        top_p: 1,
        frequency_penalty: 0,
        presence_penalty: 0
    };
    $.ajax({
        type: 'POST',
        url: 'https://api.openai.com/v1/chat/completions',
        headers: {
            'Content-Type': 'application/json',
            'Authorization': 'Bearer ' + openAIKey
        },
        data: JSON.stringify(data),
        success: function(response) {
            const botResponse = response.choices[0].message.content;
            console.log(botResponse);

   // Create a new div element to contain the response
    //const responseContainer = document.createElement('div');
    //responseContainer.innerHTML = botResponse; // Potentially dangerous if the content isn't trusted
    showCodeEditorWithLivePreview(botResponse); // Pass the content to the editor setup function
    const extract = extractTextSections(botResponse);
    console.log("\r\n*****Extract*****\r\n" + extract + "\r\n*****End Extract*****\r\n");
    requestAestheticDesignQuestions(extract, userPreferences);
    resolve(botResponse); // Resolve the promise when the AJAX call is successful

    // If there is CSS included that you want to apply to the existing page, extract it and append to the head
    const styleMatch = botResponse.match(/<style>(.*?)<\/style>/s); // Use regex to extract CSS
    if (styleMatch && styleMatch[1]) {
        const styleElement = document.createElement('style');
        styleElement.textContent = styleMatch[1];
        document.head.appendChild(styleElement);
    }

        },
        error: function(error) {
            console.error('Error calling OpenAI API:', error);
		reject(error); // Reject the promise if there's an error
        }
    });

	  });
}


// Function to change the image
function changeImage() {
    if (currentImageIndex < imageUrls.length) {
        currentImage = imageUrls[currentImageIndex];
        imageDisplay.style.backgroundImage = `url('${imageUrls[currentImageIndex]}')`;
        currentImageIndex++;
    } else {
        // Repeat from beginning or stop changing images
        currentImageIndex = 0;
        currentImage = imageUrls[0];
        imageDisplay.style.backgroundImage = `url('${currentImage}')`;
    }
}

// Function to start the image transitions
function startImageTransitions() {
    // Change images every imageDuration milliseconds
    setInterval(changeImage, imageDuration);
}

// Start the transitions when the music starts playing
document.getElementById('play-pause-btn').addEventListener('click', (e) => {
    if (audioPlayer.paused) {
        // The music and images will both start
        audioPlayer.play();
        startImageTransitions();
    } else {
        audioPlayer.pause();
        // Optionally pause the image transitions too
    }
});

// Helper function to extract the base name of the image
function extractBaseName(imagePath) {
    // Extract the base name using a regular expression that strips out the directory and file extension
    const baseNameMatch = imagePath.match(/\/([^\/]*)\.(jpg|jpeg|png|gif)$/i);
    return baseNameMatch ? baseNameMatch[1] : '';
}

function togglePlayPause() {
    const playPauseBtn = document.getElementById('play-pause-btn');
    if (audioPlayer.paused || audioPlayer.ended) {
        playPauseBtn.innerHTML = '<i class="fas fa-pause"></i>';
        audioPlayer.play();
    } else {
        playPauseBtn.innerHTML = '<i class="fas fa-play"></i>';
        audioPlayer.pause();
    }
}

function summarizePreferences(preferences) {
    // Use OpenAI API to generate a summary and CSS suggestions based on preferences
    // ...
}
