<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

require_once '../db.php';
require_once '../functions.php';

function sendResponse($status = 200, $message = '', $data = null)
{
    http_response_code($status);
    echo json_encode([
        'status' => $status,
        'message' => $message,
        'data' => $data
    ]);
    exit;
}

function sendError($status = 400, $message = 'Error')
{
    sendResponse($status, $message, null);
}

function getRequestMethod()
{
    return $_SERVER['REQUEST_METHOD'];
}

function getJsonInput()
{
    return json_decode(file_get_contents('php://input'), true);
}
