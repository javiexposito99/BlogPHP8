<?php 

class Articulo{
    private $conn;
    private $table = 'articulos';

    // Propiedades del artículo
    public $id;
    public $titulo;
    public $imagen;
    public $texto;
    public $fecha_creacion;

    public function __construct($db){
        $this->conn = $db;
    }


    // Obtener todos los artículos
    public function obtenerArticulos(){
        $query = 'SELECT * FROM ' . $this->table . ' ORDER BY fecha_creacion DESC';
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $articulos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $articulos;
    }

    // Obtener un artículo por ID
    public function obtenerArticuloIndividual($id){
        $query = 'SELECT * FROM ' . $this->table . ' WHERE id = ? LIMIT 0,1';
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        $articulo = $stmt->fetch(PDO::FETCH_ASSOC);
        return $articulo;
    }

    // Crear un nuevo artículo
    public function crearArticulo($titulo, $newImagen, $texto){
        $query = 'INSERT INTO ' . $this->table . ' (titulo, imagen, texto) VALUES (:titulo, :imagen, :texto)';
        
        $stmt = $this->conn->prepare($query);

        // Vinculación de parámetros
        $stmt->bindParam(':titulo', $titulo);
        $stmt->bindParam(':imagen', $newImagen);
        $stmt->bindParam(':texto', $texto);

        if($stmt->execute()){
            return true;
        }

        printf("Error: %s.\n", $stmt->errorInfo()[2]);
        return false;
    }

    // Actualizar un artículo existente
    public function actualizarArticulo($id, $titulo, $newImagen, $texto){

        if($newImagen == ""){
            $query = 'UPDATE ' . $this->table . ' SET titulo = :titulo, texto = :texto WHERE id = :id';
            $stmt = $this->conn->prepare($query);
            // Vinculación de parámetros
            $stmt->bindParam(':id', $id);
            $stmt->bindParam(':titulo', $titulo);
            $stmt->bindParam(':texto', $texto);
            if($stmt->execute()){
                return true;
            }

        }else{

            $query = 'UPDATE ' . $this->table . ' SET titulo = :titulo, imagen = :imagen, texto = :texto WHERE id = :id';
            
            $stmt = $this->conn->prepare($query);

            // Vinculación de parámetros
            $stmt->bindParam(':id', $id);
            $stmt->bindParam(':titulo', $titulo);
            $stmt->bindParam(':imagen', $newImagen);
            $stmt->bindParam(':texto', $texto);

            if($stmt->execute()){
                return true;
            }
        
        }
        printf("Error: %s.\n", $stmt->errorInfo()[2]);
        return false;

    }

    public function borrarArticulo($idArticulo){
        $query = 'DELETE FROM ' . $this->table . ' WHERE id = :id';
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $idArticulo);
        if($stmt->execute()){
            return true;
        }
        printf("Error: %s.\n", $stmt->errorInfo()[2]);
        

    }


}


?>