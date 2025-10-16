<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;

class AuthController extends Controller
{
    public function login()
    {
        $error = null;
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';
            
            // check users table
            $pdo = Database::getPdo($this->config);
            $stmt = $pdo->prepare('SELECT * FROM users WHERE name = :n');
            $stmt->execute([':n' => $username]);
            $user = $stmt->fetch(\PDO::FETCH_ASSOC);
            // Debug logging for hosting: write admin user row and verification result to PHP error log
            error_log('ADMIN LOGIN DEBUG: username=' . $username . ' user=' . json_encode($user));
            // Also append to a local debug file so it can be downloaded via FTP
            @file_put_contents(__DIR__ . '/../../error_debug.log', "ADMIN LOGIN: username={$username} user=" . json_encode($user) . "\n", FILE_APPEND);
            $adminPwOk = $user ? password_verify($password, $user['password']) : false;
            error_log('ADMIN LOGIN DEBUG: password_verify=' . ($adminPwOk ? 'true' : 'false') . ' role_id=' . ($user['role_id'] ?? 'null'));
            if ($user && $adminPwOk && (int)($user['role_id'] ?? 0) === 1) {
                // store useful session info
                $_SESSION['role'] = 'admin';
                $_SESSION['user_id'] = $user['id'] ?? null;
                $_SESSION['user_name'] = $user['name'] ?? null;
                $this->redirect($this->url('admin/index'));
                return;
            }
            $error = 'Invalid credentials or not an admin';
        }
        $this->render('auth/login', ['error' => $error]);
    }

    // frontend user login (non-admin)
    public function userLogin()
    {
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $phone_number = $_POST['phone_number'] ?? '';
            $password = $_POST['password'] ?? '';
            $pdo = Database::getPdo($this->config);
            $stmt = $pdo->prepare('SELECT * FROM users WHERE phone = :p');
            $stmt->execute([':p' => $phone_number]);
            $user = $stmt->fetch(\PDO::FETCH_ASSOC);
            // Debug logging for InfinityFree: write user row and verification result to PHP error log
            error_log('LOGIN DEBUG: phone=' . $phone_number . ' user=' . json_encode($user));
            @file_put_contents(__DIR__ . '/../../error_debug.log', "USER LOGIN: phone={$phone_number} user=" . json_encode($user) . "\n", FILE_APPEND);
            $pwOk = $user ? password_verify($password, $user['password']) : false;
            error_log('LOGIN DEBUG: password_verify=' . ($pwOk ? 'true' : 'false') . ' role_id=' . ($user['role_id'] ?? 'null'));
            @file_put_contents(__DIR__ . '/../../error_debug.log', "USER LOGIN: password_verify=" . ($pwOk ? 'true' : 'false') . " role_id=" . ($user['role_id'] ?? 'null') . "\n", FILE_APPEND);
            if ($user && $pwOk && (int)($user['role_id'] ?? 0) === 2) {
                // store useful session info
                $_SESSION['role'] = 'user';
                $_SESSION['user_id'] = $user['id'] ?? null;
                $_SESSION['user_name'] = $user['name'] ?? null;
                $this->redirect($this->url('/'));
                return;
            }
            $error = 'Invalid credentials';
        }

        $this->render('frontend/auth/login', ['error' => $error]);
    }

    // frontend user registration
    public function userRegister()
    {
        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $phone_number = trim($_POST['phone_number'] ?? '');
            $password = $_POST['password'] ?? '';
            $password2 = $_POST['password2'] ?? '';

            if ($phone_number === '' || $password === '') {
                $error = 'Phone number and password are required';
            } elseif ($password !== $password2) {
                $error = 'Passwords do not match';
            } else {
                $pdo = Database::getPdo($this->config);
                // check existing
                $stmt = $pdo->prepare('SELECT id FROM users WHERE phone = :p');
                $stmt->execute([':p' => $phone_number]);
                if ($stmt->fetch()) {
                    $error = 'Phone number already taken';
                } else {
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    $role = 2;
                    $name = $_POST['name'] ?? 'User';
                    $ins = $pdo->prepare('INSERT INTO users (phone, name, password, role_id) VALUES (:p, :n, :pw, :r)');
                    $ins->execute([':p' => $phone_number, ':n' => $name, ':pw' => $hash, ':r' => $role]);
                    // redirect to login
                    $this->redirect($this->url('user/login'));
                    return;
                }
            }
        }

        $this->render('frontend/auth/register', ['error' => $error]);
    }

    public function logout()
    {
        $role = $_SESSION['role'] ?? null;
        unset($_SESSION['role']);
        if($role === 'admin' && $role != null){
            $this->redirect($this->url('/admin/login'));
            return;
        }
        else{
            $this->redirect($this->url('/'));
            return;
        }
    }
}
