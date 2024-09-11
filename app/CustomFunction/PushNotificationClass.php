<?php

namespace App\CustomFunction;

class PushNotificationClass
{
    function sendFirebaseNotification($tokens, $title, $body, $serviceAccountFile)
    {
        $credentials = json_decode(file_get_contents($serviceAccountFile), true);

        $jwt = $this->getToken($credentials);

        $url = env('GOOGLE_API_BATCH_URL');

        $boundary = uniqid();

        $headers = [
            "Authorization: Bearer " . $jwt,
            "Content-Type: multipart/mixed; boundary=" . $boundary
        ];

        $batchBody = '';
        foreach ($tokens as $token) {
            $message = [
                "message" => [
                    "token" => $token,
                    "notification" => [
                        "title" => $title,
                        "body" => $body
                    ],
                ]
            ];

            // Encode the message as JSON
            $messageJson = json_encode($message);
            // Add the subrequest to the batch body
            $batchBody .= "--$boundary\r\n";
            $batchBody .= "Content-Type: application/http\r\n";
            $batchBody .= "Content-Transfer-Encoding: binary\r\n\r\n";
            $batchBody .= "POST /v1/projects/{$credentials['project_id']}/messages:send HTTP/1.1\r\n";
            $batchBody .= "Content-Type: application/json; charset=UTF-8\r\n\r\n";
            $batchBody .= $messageJson . "\r\n";
        }

        $batchBody .= "--$boundary--";
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_POSTFIELDS => $batchBody,
            CURLOPT_SSL_VERIFYPEER => true, // Set to true if HTTPS is used
            CURLOPT_SSL_VERIFYHOST => 2 // Check the existence of a common name and also verify that it matches the hostname provided
        ]);

        $response = curl_exec($ch);

        curl_close($ch);
        if ($response === false) {
            return ['success' => false];
        } else {
            return ['success' => true];
        }
    }

    // Function to get JWT token
    function getToken($credentials)
    {
        $now = time();
        $expiry = $now + 3600; // Token valid for 1 hour

        // Prepare the JWT payload
        $payload = [
            "iss" => $credentials['client_email'],
            "scope" => "https://www.googleapis.com/auth/firebase.messaging",
            "aud" => "https://www.googleapis.com/oauth2/v4/token",
            "iat" => $now,
            "exp" => $expiry
        ];

        // Encode the payload as base64
        $base64Payload = base64_encode(json_encode($payload));

        // Prepare the header
        $header = [
            "alg" => "RS256",
            "typ" => "JWT"
        ];

        // Encode the header as base64
        $base64Header = base64_encode(json_encode($header));

        // Prepare the unsigned JWT
        $unsignedJWT = $base64Header . "." . $base64Payload;

        // Sign the JWT using the private key
        $signature = '';
        $privateKey = openssl_pkey_get_private($credentials['private_key']);
        openssl_sign($unsignedJWT, $signature, $privateKey, "sha256");

        // Encode the signature as base64
        $base64Signature = base64_encode($signature);

        // Prepare the JWT
        $jwt = $unsignedJWT . "." . $base64Signature;

        // Exchange the JWT for a Google OAuth2 access token
        $url = "https://www.googleapis.com/oauth2/v4/token";
        $postData = [
            "grant_type" => "urn:ietf:params:oauth:grant-type:jwt-bearer",
            "assertion" => $jwt
        ];

        // Initialize cURL session
        $ch = curl_init();

        // Set cURL options
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query($postData),
            CURLOPT_SSL_VERIFYPEER => true, // Set to true if HTTPS is used
            CURLOPT_SSL_VERIFYHOST => 2 // Check the existence of a common name and also verify that it matches the hostname provided
        ]);

        // Execute cURL session
        $response = curl_exec($ch);

        // Check for errors
        if ($response === false) {
            echo "cURL Error: " . curl_error($ch);
        }

        // Close cURL session
        curl_close($ch);

        // Decode the JSON response
        $responseData = json_decode($response, true);

        // Return the access token
        return $responseData['access_token'];
    }
}
