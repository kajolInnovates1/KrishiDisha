<?php
require_once 'config.php';

$method = getRequestMethod();
$action = $_GET['action'] ?? '';
$id = $_GET['id'] ?? 0;

if ($method === 'GET') {
    if ($action === 'list') {
        $filters = [
            'region' => $_GET['region'] ?? '',
            'soil' => $_GET['soil'] ?? '',
            'season' => $_GET['season'] ?? '',
            'vitamin' => $_GET['vitamin'] ?? '',
            'search' => $_GET['search'] ?? ''
        ];
        $crops = searchCrops($filters);
        sendResponse(200, 'Crops retrieved successfully', $crops);
    } elseif ($action === 'get' && $id > 0) {
        $crop = getCropById($id);
        if ($crop) {
            sendResponse(200, 'Crop details', $crop);
        } else {
            sendError(404, 'Crop not found');
        }
    } elseif ($action === 'regions') {
        $regions = getDistinctColumn('region');
        sendResponse(200, 'Regions retrieved', $regions);
    } elseif ($action === 'soils') {
        $soils = getDistinctColumn('soil');
        sendResponse(200, 'Soils retrieved', $soils);
    } elseif ($action === 'seasons') {
        $seasons = getDistinctColumn('season');
        sendResponse(200, 'Seasons retrieved', $seasons);
    } elseif ($action === 'vitamins') {
        $vitamins = getDistinctColumn('vitamin');
        sendResponse(200, 'Vitamins retrieved', $vitamins);
    } else {
        sendError(400, 'Invalid action');
    }
} elseif ($method === 'POST') {
    $data = getJsonInput();
    if (!$data) {
        sendError(400, 'Invalid JSON input');
    }

    if ($action === 'create') {
        $name = $data['name'] ?? '';
        if (!$name) {
            sendError(400, 'Crop name is required');
        }

        $result = mysqli_query($GLOBALS['conn'], "INSERT INTO crops (name, scientific_name, origin, availability, history, variety, global_demand, export_import, region, soil, season, vitamin, recipe, profitability, image_url) 
        VALUES (
            '" . sanitize($data['name']) . "',
            '" . sanitize($data['scientific_name'] ?? '') . "',
            '" . sanitize($data['origin'] ?? '') . "',
            '" . sanitize($data['availability'] ?? '') . "',
            '" . sanitize($data['history'] ?? '') . "',
            '" . sanitize($data['variety'] ?? '') . "',
            '" . sanitize($data['global_demand'] ?? '') . "',
            '" . sanitize($data['export_import'] ?? '') . "',
            '" . sanitize($data['region'] ?? '') . "',
            '" . sanitize($data['soil'] ?? '') . "',
            '" . sanitize($data['season'] ?? '') . "',
            '" . sanitize($data['vitamin'] ?? '') . "',
            '" . sanitize($data['recipe'] ?? '') . "',
            '" . sanitize($data['profitability'] ?? '') . "',
            '" . sanitize($data['image_url'] ?? '') . "'
        )");

        if ($result) {
            $newId = mysqli_insert_id($GLOBALS['conn']);
            sendResponse(201, 'Crop created successfully', ['id' => $newId]);
        } else {
            sendError(500, 'Failed to create crop');
        }
    } else {
        sendError(400, 'Invalid action');
    }
} elseif ($method === 'PUT') {
    $data = getJsonInput();
    if ($action === 'update' && $id > 0) {
        $setClauses = [];
        foreach (['name', 'scientific_name', 'origin', 'availability', 'history', 'variety', 'global_demand', 'export_import', 'region', 'soil', 'season', 'vitamin', 'recipe', 'profitability', 'image_url'] as $field) {
            if (isset($data[$field])) {
                $setClauses[] = "$field = '" . sanitize($data[$field]) . "'";
            }
        }

        if (empty($setClauses)) {
            sendError(400, 'No fields to update');
        }

        $result = mysqli_query($GLOBALS['conn'], "UPDATE crops SET " . implode(', ', $setClauses) . " WHERE id=$id");
        if ($result) {
            sendResponse(200, 'Crop updated successfully');
        } else {
            sendError(500, 'Failed to update crop');
        }
    } else {
        sendError(400, 'Invalid action or ID');
    }
} elseif ($method === 'DELETE') {
    if ($action === 'delete' && $id > 0) {
        $result = mysqli_query($GLOBALS['conn'], "DELETE FROM crops WHERE id=$id");
        if ($result) {
            sendResponse(200, 'Crop deleted successfully');
        } else {
            sendError(500, 'Failed to delete crop');
        }
    } else {
        sendError(400, 'Invalid action or ID');
    }
} else {
    sendError(405, 'Method not allowed');
}
