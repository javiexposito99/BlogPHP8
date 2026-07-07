<?php

    class Comentario{

        private $conn;
        private $table = 'comentarios';

        // Propiedades
        public $id;
        public $comentario;
        public $estado;
        public $fecha_creacion;
        
        public function __construct($db){
            $this->conn = $db;
        }

        // Listar todos los comentarios
        public function listarComentarios(){
            $query = 'SELECT c.id AS id_comentario, c.comentario AS comentario, c.estado AS estado, c.fecha_creacion AS fecha_creacion,
            c.usuario_id AS usuario_id, u.email AS nombre_usuario, a.titulo AS titulo_articulo FROM ' . $this->table . ' c LEFT JOIN
            usuarios u ON u.id = c.usuario_id LEFT JOIN articulos a ON a.id = c.articulo_id';

            $stmt = $this->conn->prepare($query);
            $stmt->execute();

            if($stmt->rowCount() > 0){
                $comentarios = $stmt->fetchAll(PDO::FETCH_OBJ);
                return $comentarios;
            } else {
                return [];
            }



        }

        // Leer los comentarios individuales por ID
        public function leerComentario($id){
            
            $query = 'SELECT c.id AS id_comentario, c.comentario AS comentario, c.estado AS estado, c.fecha_creacion AS fecha_creacion,
            c.usuario_id AS usuario_id, u.email AS nombre_usuario, a.titulo AS titulo_articulo FROM ' . $this->table . ' c LEFT JOIN
            usuarios u ON u.id = c.usuario_id LEFT JOIN articulos a ON a.id = c.articulo_id WHERE c.id = :id';

            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            $stmt->execute();

            if($stmt->rowCount() > 0){
                $comentario = $stmt->fetch(PDO::FETCH_OBJ);
                return $comentario;
            } else {
                return null;
            }
        }

        // Actualizar el estado del comentario
        public function actualizarEstado($id, $estado){
            $query = 'UPDATE ' . $this->table . ' SET estado = :estado WHERE id = :id';
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':estado', $estado);
            $stmt->bindParam(':id', $id);

            if($stmt->execute()){
                return true;
            } else {
                return false;
            }
        }

        // Borrar comentario
        public function borrarComentario($id){
            $query = 'DELETE FROM ' . $this->table . ' WHERE id = :id';
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);

            if($stmt->execute()){
                return true;
            } else {
                return false;
            }
        }

        // Leer comentarios por articulo
        public function leerComentariosPorArticulo($articulo_id){
            $query = 'SELECT c.id AS id_comentario, c.comentario AS comentario, c.estado AS estado, c.fecha_creacion AS fecha_creacion,
            c.usuario_id AS usuario_id, u.email AS nombre_usuario FROM ' . $this->table . ' c LEFT JOIN
            usuarios u ON u.id = c.usuario_id WHERE c.articulo_id = :articulo_id AND c.estado = "aprobado" ORDER BY c.fecha_creacion DESC';

            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':articulo_id', $articulo_id);
            $stmt->execute();

            if($stmt->rowCount() > 0){
                $comentarios = $stmt->fetchAll(PDO::FETCH_OBJ);
                return $comentarios;
            } else {
                return [];
            }
        }

        // Crear un nuevo comentario
        public function crearComentario($comentario, $usuario_id, $articulo_id){
            $query = 'INSERT INTO ' . $this->table . ' (comentario, usuario_id, articulo_id, estado) VALUES (:comentario, :usuario_id, :articulo_id, "pendiente")';
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':comentario', $comentario);
            $stmt->bindParam(':usuario_id', $usuario_id);
            $stmt->bindParam(':articulo_id', $articulo_id);

            if($stmt->execute()){
                return true;
            } else {
                return false;
            }
        }


    }




?>