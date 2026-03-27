<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/Usuario.php';

class UsuarioController {
    private $conn;
    private $usuario;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
        $this->usuario = new Usuario($this->conn);
    }

    public function index() {
        $stmt = $this->usuario->readAll();
        $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

        require_once __DIR__ . '/../views/index.php';
    }

    public function show($id) {
        $this->usuario->id = $id;
        $this->usuario->readOne();
        $usuario = $this->usuario;
        require_once __DIR__ . '/../views/view.php';
    }

    public function create() {
        require_once __DIR__ . '/../views/create.php';
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $this->usuario->nombre = $_POST['nombre'] ?? '';
            $this->usuario->apellido = $_POST['apellido'] ?? '';
            $this->usuario->correo = $_POST['correo'] ?? '';
            $this->usuario->celular = $_POST['celular'] ?? '';

            if (empty($this->usuario->nombre) || empty($this->usuario->apellido) || empty($this->usuario->correo)) {
                $_SESSION['error'] = "Nombre, apellido y correo son requeridos";
                header("Location: " . BASE_URL . "?action=create");
                exit;
            }

            if (!filter_var($this->usuario->correo, FILTER_VALIDATE_EMAIL)) {
                $_SESSION['error'] = "Formato de correo inválido";
                header("Location: " . BASE_URL . "?action=create");
                exit;
            }

            if ($this->usuario->emailExists()) {
                $_SESSION['error'] = "El correo ya está registrado";
                header("Location: " . BASE_URL . "?action=create");
                exit;
            }

            if ($this->usuario->create()) {
                $_SESSION['success'] = "Usuario creado exitosamente";
                header("Location: " . BASE_URL);
            } else {
                $_SESSION['error'] = "Error al crear usuario";
                header("Location: " . BASE_URL . "?action=create");
            }
            exit;
        }
    }

    public function edit($id) {
        $this->usuario->id = $id;
        $this->usuario->readOne();
        $usuario = $this->usuario;
        require_once __DIR__ . '/../views/edit.php';
    }

    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $this->usuario->id = $id;
            $this->usuario->nombre = $_POST['nombre'] ?? '';
            $this->usuario->apellido = $_POST['apellido'] ?? '';
            $this->usuario->correo = $_POST['correo'] ?? '';
            $this->usuario->celular = $_POST['celular'] ?? '';

            if (empty($this->usuario->nombre) || empty($this->usuario->apellido) || empty($this->usuario->correo)) {
                $_SESSION['error'] = "Nombre, apellido y correo son requeridos";
                header("Location: " . BASE_URL . "?action=edit&id=$id");
                exit;
            }

            if (!filter_var($this->usuario->correo, FILTER_VALIDATE_EMAIL)) {
                $_SESSION['error'] = "Formato de correo inválido";
                header("Location: " . BASE_URL . "?action=edit&id=$id");
                exit;
            }

            if ($this->usuario->emailExists()) {
                $_SESSION['error'] = "El correo ya está registrado por otro usuario";
                header("Location: " . BASE_URL . "?action=edit&id=$id");
                exit;
            }

            if ($this->usuario->update()) {
                $_SESSION['success'] = "Usuario actualizado exitosamente";
                header("Location: " . BASE_URL);
            } else {
                $_SESSION['error'] = "Error al actualizar usuario";
                header("Location: " . BASE_URL . "?action=edit&id=$id");
            }
            exit;
        }
    }

    public function destroy($id) {
        $this->usuario->id = $id;

        if ($this->usuario->delete()) {
            $_SESSION['success'] = "Usuario eliminado exitosamente";
        } else {
            $_SESSION['error'] = "Error al eliminar usuario";
        }

        header("Location: " . BASE_URL);
        exit;
    }
}