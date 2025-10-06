<?php
// Get the email from the URL parameter, or use a default value if not set
$email = isset($_GET['email']) ? $_GET['email'] : null;

// Check if email is provided
if (!$email) {
    echo "Please provide an email in the URL like this: ?email=email@example.com";
    exit;
}

// Target URL
$url = "https://s.activision.com/activision/signup/checkEmail";

// POST data
$data = array(
    'email' => $email // Use the email provided in the URL
);

// Initialize cURL
$ch = curl_init();

// cURL settings
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

// Execute cURL request
$response = curl_exec($ch);

// Check for cURL errors
if (curl_errno($ch)) {
    echo curl_error($ch);
} else {
    // Decode JSON response to PHP array
    $responseArray = json_decode($response, true);

    // Check if exceptionMessageList exists and is not empty
    if (isset($responseArray['exceptionMessageList']) && !empty($responseArray['exceptionMessageList'])) {
        // Print filtered exception messages
        foreach ($responseArray['exceptionMessageList'] as $message) {
            echo $message . "\n";
        }
    } else {
        // Print message if response is empty or does not contain exceptionMessageList
        
    }
}

// Close cURL
curl_close($ch);
?>
