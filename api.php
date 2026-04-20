<?php

ini_set('display_errors', 0); 

$apiToken = 'XmOJj5cQYnyso_6IFlAu';


$resource = $_GET['resource'] ?? 'character'; 
$id = $_GET['id'] ?? '';
$name = $_GET['name'] ?? '';

$url = "https://the-one-api.dev/v2/" . $resource;

if (!empty($id)) {
    $url .= "/" . $id;
} elseif (!empty($name)) {
    // L'API demande ce format pour les noms : ?name=/Nom/i
    $url .= "?name=" . urlencode($name);
}


$options = [
    "http" => [
        "method" => "GET",
        "header" => [
            "Authorization: Bearer $apiToken",
            "Content-Type: application/json"
        ],
        "ignore_errors" => true
    ],
    "ssl" => [
        "verify_peer" => false,
        "verify_peer_name" => false,
    ]
];

$context = stream_context_create($options);

// 5. Exécution de la requête (On récupère les données ici)
$response = file_get_contents($url, false, $context);

// 6. Nettoyage et Affichage (On envoie enfin le résultat au JS)
if (ob_get_length()) ob_clean(); // Nettoie les espaces vides parasites
header('Content-Type: application/json');

if ($response === FALSE) {
    http_response_code(500);
    echo json_encode(['error' => 'Impossible de contacter la Terre du Milieu.']);
} else {
    echo $response;
}
exit;