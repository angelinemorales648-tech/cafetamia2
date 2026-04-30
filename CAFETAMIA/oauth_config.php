<?php
require_once 'env.php';

// GOOGLE OAuth
define('GOOGLE_CLIENT_ID',     $_ENV['GOOGLE_CLIENT_ID']);      // ← variable name, hindi actual value
define('GOOGLE_CLIENT_SECRET', $_ENV['GOOGLE_CLIENT_SECRET']);  // ← variable name, hindi actual value
define('GOOGLE_REDIRECT_URI',  $_ENV['GOOGLE_REDIRECT_URI']);   // ← variable name, hindi actual value

// GITHUB OAuth
define('GITHUB_CLIENT_ID',     $_ENV['GITHUB_CLIENT_ID']);
define('GITHUB_CLIENT_SECRET', $_ENV['GITHUB_CLIENT_SECRET']);
define('GITHUB_REDIRECT_URI',  $_ENV['GITHUB_REDIRECT_URI']);

// MICROSOFT OAuth
define('MICROSOFT_CLIENT_ID',     $_ENV['MICROSOFT_CLIENT_ID']);
define('MICROSOFT_CLIENT_SECRET', $_ENV['MICROSOFT_CLIENT_SECRET']);
define('MICROSOFT_REDIRECT_URI',  $_ENV['MICROSOFT_REDIRECT_URI']);

// FACEBOOK OAuth
define('FACEBOOK_APP_ID',      $_ENV['FACEBOOK_APP_ID']);
define('FACEBOOK_APP_SECRET',  $_ENV['FACEBOOK_APP_SECRET']);
define('FACEBOOK_REDIRECT_URI',$_ENV['FACEBOOK_REDIRECT_URI']);
?>