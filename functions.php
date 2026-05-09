<?php
require_once 'db.php';

function getDistinctColumn($column)
{
    global $conn;
    $column = preg_replace('/[^a-zA-Z0-9_]/', '', $column);
    $query = "SELECT DISTINCT $column FROM crops WHERE $column <> '' ORDER BY $column";
    $result = mysqli_query($conn, $query);
    $values = [];
    while ($row = mysqli_fetch_assoc($result)) {
        if (!empty($row[$column])) {
            $values[] = $row[$column];
        }
    }
    return $values;
}

function searchCrops($filters = [])
{
    global $conn;
    $conditions = ['1=1'];
    if (!empty($filters['region'])) {
        $conditions[] = "region = '" . sanitize($filters['region']) . "'";
    }
    if (!empty($filters['soil'])) {
        $conditions[] = "soil = '" . sanitize($filters['soil']) . "'";
    }
    if (!empty($filters['season'])) {
        $conditions[] = "season = '" . sanitize($filters['season']) . "'";
    }
    if (!empty($filters['vitamin'])) {
        $conditions[] = "vitamin LIKE '%" . sanitize($filters['vitamin']) . "%'";
    }
    if (!empty($filters['search'])) {
        $term = sanitize($filters['search']);
        $conditions[] = "(name LIKE '%$term%' OR scientific_name LIKE '%$term%' OR history LIKE '%$term%' OR variety LIKE '%$term%')";
    }
    $query = 'SELECT * FROM crops WHERE ' . implode(' AND ', $conditions) . ' ORDER BY id DESC LIMIT 12';
    $result = mysqli_query($conn, $query);
    $crops = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $crops[] = $row;
    }
    return $crops;
}

function getCropById($id)
{
    global $conn;
    $id = intval($id);
    $result = mysqli_query($conn, "SELECT * FROM crops WHERE id = $id LIMIT 1");
    return mysqli_fetch_assoc($result);
}

function getDiseasesByCrop($cropId)
{
    global $conn;
    $cropId = intval($cropId);
    $result = mysqli_query($conn, "SELECT * FROM diseases WHERE crop_id = $cropId ORDER BY id DESC");
    $diseases = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $diseases[] = $row;
    }
    return $diseases;
}

function getCountryInfo($cropId)
{
    global $conn;
    $cropId = intval($cropId);
    $result = mysqli_query($conn, "SELECT * FROM crop_countries WHERE crop_id = $cropId ORDER BY country ASC");
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

function getConsultationsByUser($userId)
{
    global $conn;
    $userId = intval($userId);
    $result = mysqli_query($conn, "SELECT * FROM consultations WHERE user_id = $userId ORDER BY created_at DESC");
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

function getAllConsultations()
{
    global $conn;
    $result = mysqli_query($conn, "SELECT c.*, u.name AS user_name, u.email AS user_email FROM consultations c JOIN users u ON c.user_id = u.id ORDER BY c.created_at DESC");
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}
