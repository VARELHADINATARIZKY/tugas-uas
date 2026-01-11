<?php
require_once __DIR__ . '/../Models/User.php';

class UserController extends Controller {

    // Tampilkan semua user
    public function index() {
        $userModel = new User();
        $users = $userModel->all();
        $this->view('user/index', ['users' => $users]);
    }

    // Tambah user baru
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'username' => $_POST['username'],
                'password' => $_POST['password'],
                'role' => $_POST['role']
            ];
            $userModel = new User();
            $userModel->create($data);
            header('Location: /user');
        }
        $this->view('user/create');
    }

    // Edit user
    public function edit() {
        $id = $_GET['id'];
        $userModel = new User();
        $user = $userModel->all();
        $selectedUser = null;
        foreach($user as $u){
            if($u['id'] == $id){
                $selectedUser = $u;
                break;
            }
        }

        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $data = [
                'username' => $_POST['username'],
                'password' => $_POST['password'],
                'role' => $_POST['role']
            ];

            $stmt = $userModel->db->prepare("UPDATE users SET username=?, password=?, role=? WHERE id=?");
            $stmt->execute([
                $data['username'],
                password_hash($data['password'], PASSWORD_DEFAULT),
                $data['role'],
                $id
            ]);

            header('Location: /user');
        }

        $this->view('user/edit', ['user' => $selectedUser]);
    }

    // Hapus user
    public function delete() {
        $id = $_GET['id'];
        $userModel = new User();
        $stmt = $userModel->db->prepare("DELETE FROM users WHERE id=?");
        $stmt->execute([$id]);
        header('Location: /user');
    }
}
