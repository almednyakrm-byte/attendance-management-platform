<?php
// Import database connection
require_once 'db.php';

// Initialize database connection
$dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME;
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];
$pdo = new PDO($dsn, DB_USER, DB_PASSWORD, $options);

// Function to validate user role
function validateUserRole($role) {
    // For demonstration purposes, assume the user role is stored in a session variable
    if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== $role) {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }
}

// Handle GET requests
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Validate user role
    validateUserRole('user');

    // Retrieve all students
    $stmt = $pdo->prepare('SELECT * FROM طلاب');
    $stmt->execute();
    $students = $stmt->fetchAll();

    // Set HTTP response headers
    header('Content-Type: application/json');
    http_response_code(200);

    // Output students in JSON format
    echo json_encode($students);
}

// Handle POST requests
elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate user role
    validateUserRole('admin');

    // Read input data
    $input = json_decode(file_get_contents('php://input'), true);

    // Validate input data
    if (!isset($input['name']) || !isset($input['grade'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }

    // Sanitize input data
    $name = filter_var($input['name'], FILTER_SANITIZE_STRING);
    $grade = filter_var($input['grade'], FILTER_SANITIZE_NUMBER_INT);

    // Insert new student
    $stmt = $pdo->prepare('INSERT INTO طلاب (name, grade) VALUES (:name, :grade)');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':grade', $grade);
    $stmt->execute();

    // Set HTTP response headers
    header('Content-Type: application/json');
    http_response_code(201);

    // Output created student ID
    echo json_encode(['id' => $pdo->lastInsertId()]);
}

// Handle PUT requests
elseif ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Validate user role
    validateUserRole('admin');

    // Read input data
    $input = json_decode(file_get_contents('php://input'), true);

    // Validate input data
    if (!isset($input['id']) || !isset($input['name']) || !isset($input['grade'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }

    // Sanitize input data
    $id = filter_var($input['id'], FILTER_SANITIZE_NUMBER_INT);
    $name = filter_var($input['name'], FILTER_SANITIZE_STRING);
    $grade = filter_var($input['grade'], FILTER_SANITIZE_NUMBER_INT);

    // Update existing student
    $stmt = $pdo->prepare('UPDATE طلاب SET name = :name, grade = :grade WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':grade', $grade);
    $stmt->execute();

    // Set HTTP response headers
    header('Content-Type: application/json');
    http_response_code(200);

    // Output updated student data
    echo json_encode(['message' => 'Student updated successfully']);
}

// Handle DELETE requests
elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Validate user role
    validateUserRole('admin');

    // Read input data
    $input = json_decode(file_get_contents('php://input'), true);

    // Validate input data
    if (!isset($input['id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }

    // Sanitize input data
    $id = filter_var($input['id'], FILTER_SANITIZE_NUMBER_INT);

    // Delete existing student
    $stmt = $pdo->prepare('DELETE FROM طلاب WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    // Set HTTP response headers
    header('Content-Type: application/json');
    http_response_code(200);

    // Output deletion confirmation
    echo json_encode(['message' => 'Student deleted successfully']);
}

// Handle invalid request methods
else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}