<?php

require __DIR__ . "/vendor/autoload.php";

$client = new Google\Client();

$client->setClientId(
    "687679280141-8dbc13g9sdugnl3vrpei0enmjpshfujg.apps.googleusercontent.com",
);
$client->setClientSecret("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");
$client->setRedirectUri("http://localhost/login/redirect.php");

if (!isset($_GET["code"])) {
    exit("Login failed");
}

$token = $client->fetchAccessTokenWithAuthCode($_GET["code"]);

$client->setAccessToken($token["access_token"]);

$oauth = new Google\Service\Oauth2($client);

$userinfo = $oauth->userinfo->get();

var_dump(
    $userinfo->email,
    $userinfo->familyName,
    $userinfo->givenName,
    $userinfo->name,
);
