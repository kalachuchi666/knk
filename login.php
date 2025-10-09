<?php

require __DIR__ . "/vendor/autoload.php";

$client = new Google\Client();

$client->setClientId(
    "687679280141-8dbc13g9sdugnl3vrpei0enmjpshfujg.apps.googleusercontent.com",
);
$client->setClientSecret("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");
$client->setRedirectUri("http://localhost/login/redirect.php");

$client->addScope("email");
$client->addScope("profile");

$url = $client->createAuthUrl();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Google Login Example</title>
</head>
<body>

    <a href="<?= $url ?>">Sign in with Google</a>

</body>
</html>
