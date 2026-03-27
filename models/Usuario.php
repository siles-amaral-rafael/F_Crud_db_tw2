<?php
class Usuario {
    private $conn;
    private $table_name = "usuarios";

    public $id;
    public $nombre;
    public $apellido;
    public $correo;
    public $celular;
    public $creado_en;
    public $actualizado_en;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create() {
        $query = "INSERT INTO {$this->table_name} 
                  SET nombre=:nombre, apellido=:apellido, correo=:correo, celular=:celular";

        $stmt = $this->conn->prepare($query);

        $this->sanitize();

        $stmt->bindParam(":nombre", $this->nombre);
        $stmt->bindParam(":apellido", $this->apellido);
        $stmt->bindParam(":correo", $this->correo);
        $stmt->bindParam(":celular", $this->celular);

        return $stmt->execute();
    }

    public function readAll() {
        $query = "SELECT * FROM {$this->table_name} ORDER BY creado_en DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function readOne() {
        $query = "SELECT * FROM {$this->table_name} WHERE id = ? LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            foreach ($row as $key => $value) {
                $this->$key = $value;
            }
        }
    }

    public function update() {
        $query = "UPDATE {$this->table_name} 
                  SET nombre=:nombre, apellido=:apellido, correo=:correo, celular=:celular 
                  WHERE id=:id";

        $stmt = $this->conn->prepare($query);

        $this->sanitize();

        $stmt->bindParam(":nombre", $this->nombre);
        $stmt->bindParam(":apellido", $this->apellido);
        $stmt->bindParam(":correo", $this->correo);
        $stmt->bindParam(":celular", $this->celular);
        $stmt->bindParam(":id", $this->id);

        return $stmt->execute();
    }

    public function delete() {
        $query = "DELETE FROM {$this->table_name} WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        return $stmt->execute();
    }

    public function emailExists() {
        $query = "SELECT id FROM {$this->table_name} WHERE correo = ? AND id != ?";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(1, $this->correo);
        $stmt->bindParam(2, $this->id);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }

    private function sanitize() {
        $this->nombre = htmlspecialchars(strip_tags($this->nombre));
        $this->apellido = htmlspecialchars(strip_tags($this->apellido));
        $this->correo = htmlspecialchars(strip_tags($this->correo));
        $this->celular = htmlspecialchars(strip_tags($this->celular));
    }
}