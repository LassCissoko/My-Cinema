<?php
ini_set('display_errors', 0);
error_reporting(E_ALL);

header('Content-Type: application/json; charset=UTF-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/models/Movie.php';
require_once __DIR__ . '/models/Room.php';
require_once __DIR__ . '/models/Screening.php';
require_once __DIR__ . '/repositories/MovieRepository.php';
require_once __DIR__ . '/repositories/RoomRepository.php';
require_once __DIR__ . '/repositories/ScreeningRepository.php';
require_once __DIR__ . '/services/ScreeningService.php';
require_once __DIR__ . '/controllers/MovieController.php';
require_once __DIR__ . '/controllers/RoomController.php';
require_once __DIR__ . '/controllers/ScreeningController.php';

session_start();

$db  = new Database();
$pdo = $db->getConnection();

$request = $_GET['request'] ?? '';
$action  = $_GET['action'] ?? 'list';

switch ($request) {

    case 'login':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['error' => 'Méthode non autorisée.']);
            break;
        }
        $raw      = (string) file_get_contents('php://input');
        $decoded  = json_decode($raw, true);
        $body     = is_array($decoded) ? $decoded : $_POST;
        $username = trim((string) ($body['username'] ?? ''));
        $password = trim((string) ($body['password'] ?? ''));

        if ($username === 'admin' && $password === 'Admin123') {
            $_SESSION['admin'] = true;
            echo json_encode(['success' => true]);
        } else {
            http_response_code(401);
            echo json_encode(['error' => 'Identifiants incorrects.']);
        }
        break;

    case 'logout':
        session_destroy();
        echo json_encode(['success' => true]);
        break;

    case 'movies':
        $repo       = new MovieRepository($pdo);
        $controller = new MovieController($repo);
        if ($action === 'add')    { $controller->add();    break; }
        if ($action === 'get')    { $controller->get();    break; }
        if ($action === 'update') { $controller->update(); break; }
        if ($action === 'delete') { $controller->delete(); break; }
        $controller->list();
        break;

    case 'rooms':
        $repo       = new RoomRepository($pdo);
        $controller = new RoomController($repo);
        if ($action === 'add')    { $controller->add();    break; }
        if ($action === 'get')    { $controller->get();    break; }
        if ($action === 'update') { $controller->update(); break; }
        if ($action === 'delete') { $controller->delete(); break; }
        $controller->list();
        break;

    case 'screenings':
        $screeningRepo  = new ScreeningRepository($pdo);
        $movieRepo      = new MovieRepository($pdo);
        $service        = new ScreeningService($screeningRepo, $movieRepo);
        $controller     = new ScreeningController($screeningRepo, $service);
        if ($action === 'add')    { $controller->add();    break; }
        if ($action === 'get')    { $controller->get();    break; }
        if ($action === 'update') { $controller->update(); break; }
        if ($action === 'delete') { $controller->delete(); break; }
        $controller->list();
        break;

    default:
        http_response_code(404);
        echo json_encode(['error' => 'Route introuvable.']);
        break;
}
