<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\JwtHelper;
use App\Models\User;

class ApiAuthController extends Controller
{
    // POST /api/login
    public function login()
    {
        error_log('API LOGIN: ' . $_SERVER['REQUEST_METHOD'] . ' ' . ($_SERVER['REQUEST_URI'] ?? ''));
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['error' => 'Method not allowed']);
            return;
        }
        $input = json_decode(file_get_contents('php://input'), true);
        $username = $input['username'] ?? '';
        $password = $input['password'] ?? '';
        if ($username === '' || $password === '') {
            http_response_code(400);
            echo json_encode(['error' => 'Missing username or password']);
            return;
        }
        $userModel = new User($this->config);
        $user = $userModel->findByUsername($username);
        if (!$user || !password_verify($password, $user['password'])) {
            http_response_code(401);
            echo json_encode(['error' => 'Invalid credentials']);
            return;
        }
        $token = JwtHelper::encode(['user_id' => $user['id'], 'username' => $user['name']]);
        echo json_encode(['token' => $token]);
    }

    // POST /api/register
    public function register()
    {
        error_log('API REGISTER: ' . $_SERVER['REQUEST_METHOD'] . ' ' . ($_SERVER['REQUEST_URI'] ?? ''));
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'error' => 'Method not allowed']);
            return;
        }
        $input = json_decode(file_get_contents('php://input'), true);
        $username = trim($input['username'] ?? '');
        $password = $input['password'] ?? '';
        $phone = trim($input['phone'] ?? '');
        if ($username === '' || $password === '' || $phone === '') {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Missing username, password, or phone']);
            return;
        }
        $userModel = new \App\Models\User($this->config);
        if ($userModel->findByUsername($username)) {
            http_response_code(409);
            echo json_encode(['success' => false, 'error' => 'Username already exists']);
            return;
        }
        $userId = $userModel->create([
            'username' => $username,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'phone' => $phone
        ]);
        echo json_encode([
            'success' => true,
            'user_id' => $userId,
            'message' => 'Registration successful'
        ]);
    }
}
