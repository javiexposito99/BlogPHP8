<?php 

    class Usuario {
        private $conn;
        private $table = 'usuarios';

        //Propiedades del usuario
        public $id;
        public $nombre;
        public $email;
        public $password;
        public $rol_id;
        public $fecha_creacion;

        //Contructor con conexión a la base de datos
        public function __construct($db){
            $this->conn = $db;
        }

        //Leer usuarios
        public function leer(){
            $query = 'SELECT 
                        u.id AS usuario_id,
                        u.nombre AS usuario_nombre,
                        u.email AS usuario_email,
                        u.password AS usuario_password,
                        u.rol_id AS usuario_rol_id,
                        u.fecha_creacion AS usuario_fecha_creacion,
                        r.nombre AS rol_nombre
                    FROM ' . $this->table . ' u
                    INNER JOIN roles r ON u.rol_id = r.id';

            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            $usuarios = $stmt->fetchAll(PDO::FETCH_OBJ);

            return $usuarios;
        }

        public function leer_individualmente($id){
            $query = 'SELECT 
                        u.id AS usuario_id,
                        u.nombre AS usuario_nombre,
                        u.email AS usuario_email,
                        u.password AS usuario_password,
                        u.rol_id AS usuario_rol_id,
                        u.fecha_creacion AS usuario_fecha_creacion,
                        r.nombre AS rol_nombre
                    FROM ' . $this->table . ' u
                    INNER JOIN roles r ON u.rol_id = r.id
                    WHERE u.id = :id';

            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            $usuario = $stmt->fetch(PDO::FETCH_OBJ);

            return $usuario;
        }

        //Editar usuario
        public function editar_usuario($id, $nombre, $email, $rol_id){
            $query = 'UPDATE usuarios
                    SET nombre = :nombre,
                        email = :email,
                        rol_id = :rol_id
                    WHERE id = :id';

            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':nombre', $nombre);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':rol_id', $rol_id, PDO::PARAM_INT);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);

            return $stmt->execute();
        }


        // Eliminar usuario
        public function borrar($idUsuario) {
            $query = 'DELETE FROM ' . $this->table . ' WHERE id = :id';
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $idUsuario, PDO::PARAM_INT);
            
            if($stmt->execute()){
                return true;
            };

            printf("Error: %s.\n", $stmt->error);

        }

        // Registro de usuario
        public function registrar_usuario($nombre, $email, $password){
            $query = 'INSERT INTO usuarios (nombre, email, password, rol_id) VALUES (:nombre, :email, :password, 2)';
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':nombre', $nombre);
            $stmt->bindParam(':email', $email);
            $contraseñaEncriptada = md5($password);
            $stmt->bindParam(':password', $contraseñaEncriptada);

            if($stmt->execute()){
                return true;
            };

            printf("Error: %s.\n", $stmt->error);
        }

        // Verificar credenciales de usuario
        public function acceder($email, $password){
            $query = 'SELECT * FROM ' . $this->table . ' WHERE email = :email AND password = :password';

            $contraseñaEncriptada = md5($password);
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':password', $contraseñaEncriptada);
            
            $resultado = $stmt->execute();
            $existeUsuario = $stmt->fetch(PDO::FETCH_ASSOC);

            if($existeUsuario && $existeUsuario['password'] === $contraseñaEncriptada){
                return $existeUsuario;
            } else {
                return false;
            }

        }

    }

?>