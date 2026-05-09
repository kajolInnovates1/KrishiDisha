<?php
require_once 'config.php';

$method = getRequestMethod();
$action = $_GET['action'] ?? '';
$id = $_GET['id'] ?? 0;
$userId = $_GET['user_id'] ?? 0;

if ($method === 'GET') {
    if ($action === 'list' && $userId > 0) {
        $consultations = getConsultationsByUser($userId);
        sendResponse(200, 'User consultations retrieved', $consultations);
    } elseif ($action === 'all') {
        $consultations = getAllConsultations();
        sendResponse(200, 'All consultations retrieved', $consultations);
    } elseif ($action === 'get' && $id > 0) {
        $result = mysqli_query($GLOBALS['conn'], "SELECT c.*, u.name AS user_name, u.email AS user_email FROM consultations c JOIN users u ON c.user_id = u.id WHERE c.id=$id LIMIT 1");
        $consultation = mysqli_fetch_assoc($result);
        if ($consultation) {
            sendResponse(200, 'Consultation details', $consultation);
        } else {
            sendError(404, 'Consultation not found');
        }
    } else {
        sendError(400, 'Invalid action');
    }
} elseif ($method === 'POST') {
    $data = getJsonInput();
    if (!$data) {
        sendError(400, 'Invalid JSON input');
    }

    if ($action === 'create') {
        $userId = $data['user_id'] ?? 0;
        $subject = $data['subject'] ?? '';
        $message = $data['message'] ?? '';

        if (!$userId || !$subject || !$message) {
            sendError(400, 'user_id, subject, and message are required');
        }

        $result = mysqli_query($GLOBALS['conn'], "INSERT INTO consultations (user_id, subject, message) VALUES ($userId, '" . sanitize($subject) . "', '" . sanitize($message) . "')");

        if ($result) {
            $newId = mysqli_insert_id($GLOBALS['conn']);
            sendResponse(201, 'Consultation submitted successfully', ['id' => $newId]);
        } else {
            sendError(500, 'Failed to submit consultation');
        }
    } elseif ($action === 'reply') {
        $consultationId = $data['consultation_id'] ?? 0;
        $reply = $data['reply'] ?? '';

        if (!$consultationId || !$reply) {
            sendError(400, 'consultation_id and reply are required');
        }

        $result = mysqli_query($GLOBALS['conn'], "UPDATE consultations SET reply='" . sanitize($reply) . "', status='answered' WHERE id=$consultationId");

        if ($result) {
            sendResponse(200, 'Reply submitted successfully');
        } else {
            sendError(500, 'Failed to submit reply');
        }
    } else {
        sendError(400, 'Invalid action');
    }
} elseif ($method === 'DELETE') {
    if ($action === 'delete' && $id > 0) {
        $result = mysqli_query($GLOBALS['conn'], "DELETE FROM consultations WHERE id=$id");
        if ($result) {
            sendResponse(200, 'Consultation deleted successfully');
        } else {
            sendError(500, 'Failed to delete consultation');
        }
    } else {
        sendError(400, 'Invalid action or ID');
    }
} else {
    sendError(405, 'Method not allowed');
}
