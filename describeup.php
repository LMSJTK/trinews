<?php
// Allow from a specific origin
header('Access-Control-Allow-Origin: http://tricities.news:3000');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, X-Auth-Token, Authorization, Origin');
// A simplified example for handling the image upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['canvasImage'])) {
    $image = $_FILES['canvasImage'];
    $uploadDir = __DIR__ . '/uploads/';
    $filename = uniqid() . '.jpg'; // Generate a unique name
    $filePath = $uploadDir . $filename;

    // Log that we received an upload attempt
    error_log("Upload attempt for file: " . json_encode($image));

    if (move_uploaded_file($image['tmp_name'], $filePath)) {
        // Assuming your server is configured to serve files from the upload directory
        $publicImageUrl = 'https://tricities.news/uploads/' . $filename;
        echo json_encode(['url' => $publicImageUrl]);

        // Log the successful upload
        error_log("Uploaded file successfully: " . $publicImageUrl);
    } else {
        // Handle errors accordingly
        // Log the error
        error_log("Failed to move uploaded file.");
        
        // Send a JSON response with the error message
        echo json_encode(['error' => 'Failed to move uploaded file.']);
    }
    exit;
} else {
    // LOG the error that no file was posted or request method is not POST
    error_log("No file uploaded or wrong request method.");
    
    // This part only executes if no file was sent or the request method isn't POST
    http_response_code(400); // Bad Request
    echo json_encode(['error' => 'No file uploaded or wrong request method.']);
}
?>
