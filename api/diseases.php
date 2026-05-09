<?php
require_once 'config.php';

$method = getRequestMethod();
$action = $_GET['action'] ?? '';
$id = $_GET['id'] ?? 0;
$cropId = $_GET['crop_id'] ?? 0;

if ($method === 'GET') {
    if ($action === 'list' && $cropId > 0) {
        $diseases = getDiseasesByCrop($cropId);
        sendResponse(200, 'Diseases retrieved successfully', $diseases);
    } elseif ($action === 'get' && $id > 0) {
        $result = mysqli_query($GLOBALS['conn'], "SELECT * FROM diseases WHERE id=$id LIMIT 1");
        $disease = mysqli_fetch_assoc($result);
        if ($disease) {
            sendResponse(200, 'Disease details', $disease);
        } else {
            sendError(404, 'Disease not found');
        }
    } elseif ($action === 'all') {
        $result = mysqli_query($GLOBALS['conn'], 'SELECT * FROM diseases ORDER BY id DESC');
        $diseases = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $diseases[] = $row;
        }
        sendResponse(200, 'All diseases retrieved', $diseases);
    } else {
        sendError(400, 'Invalid action');
    }
} elseif ($method === 'POST') {
    $data = getJsonInput();
    if (!$data) {
        sendError(400, 'Invalid JSON input');
    }

    if ($action === 'create') {
        $cropId = $data['crop_id'] ?? 0;
        $name = $data['name'] ?? '';
        $symptoms = $data['symptoms'] ?? '';
        $solution = $data['solution'] ?? '';

        if (!$cropId || !$name || !$symptoms || !$solution) {
            sendError(400, 'crop_id, name, symptoms, and solution are required');
        }

        $result = mysqli_query($GLOBALS['conn'], "INSERT INTO diseases (crop_id, name, symptoms, solution, image_url) 
        VALUES ($cropId, '" . sanitize($name) . "', '" . sanitize($symptoms) . "', '" . sanitize($solution) . "', '" . sanitize($data['image_url'] ?? '') . "')");

        if ($result) {
            $newId = mysqli_insert_id($GLOBALS['conn']);
            sendResponse(201, 'Disease created successfully', ['id' => $newId]);
        } else {
            sendError(500, 'Failed to create disease');
        }
    } else {
        sendError(400, 'Invalid action');
    }
} elseif ($method === 'PUT') {
    $data = getJsonInput();
    if ($action === 'update' && $id > 0) {
        $setClauses = [];
        foreach (['crop_id', 'name', 'symptoms', 'solution', 'image_url'] as $field) {
            if (isset($data[$field])) {
                $value = is_numeric($data[$field]) ? $data[$field] : "'" . sanitize($data[$field]) . "'";
                $setClauses[] = "$field = $value";
            }
        }

        if (empty($setClauses)) {
            sendError(400, 'No fields to update');
        }

        $result = mysqli_query($GLOBALS['conn'], "UPDATE diseases SET " . implode(', ', $setClauses) . " WHERE id=$id");
        if ($result) {
            sendResponse(200, 'Disease updated successfully');
        } else {
            sendError(500, 'Failed to update disease');
        }
    } else {
        sendError(400, 'Invalid action or ID');
    }
} elseif ($method === 'DELETE') {
    if ($action === 'delete' && $id > 0) {
        $result = mysqli_query($GLOBALS['conn'], "DELETE FROM diseases WHERE id=$id");
        if ($result) {
            sendResponse(200, 'Disease deleted successfully');
        } else {
            sendError(500, 'Failed to delete disease');
        }
    } else {
        sendError(400, 'Invalid action or ID');
    }
} else {
    sendError(405, 'Method not allowed');
}
