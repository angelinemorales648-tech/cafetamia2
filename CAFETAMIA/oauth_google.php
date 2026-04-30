<?php
session_start();
require_once 'oauth_config.php';

/**
 * STEP 1: Kung gikan na sa Google (naa nay code)
 */
if (isset($_GET['code'])) {

    $token_url = "https://oauth2.googleapis.com/token";

    $data = [
        'code' => $_GET['code'],
        'client_id' => GOOGLE_CLIENT_ID,
        'client_secret' => GOOGLE_CLIENT_SECRET,
        'redirect_uri' => GOOGLE_REDIRECT_URI,
        'grant_type' => 'authorization_code'
    ];

    // POST request para makuha access token
    $options = [
        'http' => [
            'header'  => "Content-type: application/x-www-form-urlencoded",
            'method'  => 'POST',
            'content' => http_build_query($data),
        ]
    ];

    $context  = stream_context_create($options);
    $response = file_get_contents($token_url, false, $context);

    $token = json_decode($response, true);

    if (isset($token['access_token'])) {

        // STEP 2: Kuha user info
        $userinfo = file_get_contents(
            "https://www.googleapis.com/oauth2/v2/userinfo?access_token=" . $token['access_token']
        );

        $user = json_decode($userinfo, true);

        // STEP 3: Save session
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];

        // ✅ REDIRECT TO HOME
        header("Location: home.php");
        exit();

    } else {
        echo "❌ Token error!";
    }

} else {

    /**
     * STEP 0: First click → redirect to Google
     */
    $params = [
        'client_id'     => GOOGLE_CLIENT_ID,
        'redirect_uri'  => GOOGLE_REDIRECT_URI,
        'response_type' => 'code',
        'scope'         => 'openid email profile',
        'access_type'   => 'online',
        'prompt'        => 'select_account'
    ];

    $auth_url = 'https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query($params);

    header('Location: ' . $auth_url);
    exit();
}
?>