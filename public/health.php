<?php
header('Content-Type: application/json');
echo json_encode(['statut' => 'ok', 'version' => getenv('APP_VERSION') ?: 'dev']);
