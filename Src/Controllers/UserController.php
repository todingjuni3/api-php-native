<?php
namespace Src\Controllers;
use Src\Repositories\UserRepository;
use Src\validation\Validator;
use Src\Middlewares\AuthMiddleware;

class UserController extends BaseController {
    public function index() {
        AuthMiddleware::handle($this->cfg);
        $page = (int)($_GET['page'] ?? 1);
        $per = (int)($_GET['per_page'] ?? 10);
        $repo = new UserRepository($this->cfg);
        $users = $repo->paginate($page, $per);
        return $this->ok($users);
    }

    public function show($id) {
        AuthMiddleware::handle($this->cfg);
        $repo = new UserRepository($this->cfg);
        $user = $repo->find($id);
        if(!$user) return $this->error(404, 'user not found');
        return $this->ok($user);
    }

    public function store() {
        AuthMiddleware::handle($this->cfg);
        $rawInput = file_get_contents('php://input');
        $data = json_decode($rawInput, true) ?? [];
        
        // Debug: Return what we received (TEMPORARY - REMOVE IN PRODUCTION!)
        if (empty($data)) {
            return $this->error(400, 'No data received', [
                'raw_input' => $rawInput,
                'content_type' => $_SERVER['CONTENT_TYPE'] ?? 'not set',
                'request_method' => $_SERVER['REQUEST_METHOD'] ?? 'not set',
                'post_data' => $_POST,
                'get_data' => $_GET
            ]);
        }
        $validation = Validator::make($data, [
            'name' => 'required|min:3|max:100',
            'email' => 'required|email|max:150',
            'password' => 'required|min:6',
            'role' => 'enum:user,admin'
        ]);
        if($validation->fails()) return $this->error(422, 'Validation error', 
            $validation->errors());
        $name = $data['name'];
        $email = $data['email'];
        $password = password_hash($data['password'], PASSWORD_DEFAULT);
        $role = $data['role'] ?? 'user';
        $repo = new UserRepository($this->cfg);
        try {
            $user = $repo->create($name,$email,$password,$role);
            return $this->ok($user,201);
        } catch(\Throwable $e) {
            // Return actual error for debugging
            return $this->error(400, 'create failed: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    }

    public function update($id) {
        AuthMiddleware::handle($this->cfg);
        $rawInput = file_get_contents('php://input');
        $data = json_decode($rawInput, true) ?? [];
        
        // Debug: Return what we received (TEMPORARY - REMOVE IN PRODUCTION!)
        if (empty($data)) {
            return $this->error(400, 'No data received for update', [
                'id' => $id,
                'raw_input' => $rawInput,
                'content_type' => $_SERVER['CONTENT_TYPE'] ?? 'not set',
                'request_method' => $_SERVER['REQUEST_METHOD'] ?? 'not set',
                'post_data' => $_POST,
                'get_data' => $_GET
            ]);
        }
        
        $validation = Validator::make($data, [
            'name' => 'required|min:3|max:100',
            'email' => 'required|email|max:150',
            'role' => 'enum:user,admin'
        ]);
        if($validation->fails()) return $this->error(422, 'Validation error',
            $validation->errors());
        $repo = new UserRepository($this->cfg);
        try {
            $user = $repo->update($id, $data['name'], $data['email'], $data['role']);
            if(!$user) return $this->error(404, 'User not found');
            return $this->ok($user);
        } catch(\Throwable $e) {
            return $this->error(400, 'update failed: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
        }
    }

    public function destroy($id) {
        AuthMiddleware::handle($this->cfg);
        // Debug: Log that we reached this method
        error_log("DELETE method called for user ID: $id");
        
        $repo = new UserRepository($this->cfg);
        try {
            $ok = $repo->delete($id);
            if(!$ok) return $this->error(404, 'User not found or delete failed', ['id' => $id]);
            return $this->ok(['deleted' => true, 'id' => $id]);
        } catch(\Throwable $e) {
            return $this->error(400, 'delete failed: ' . $e->getMessage(), [
                'id' => $id,
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
        }
    }
}