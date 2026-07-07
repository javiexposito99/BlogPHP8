<?php include("../includes/header.php") ?>

<?php

    $baseDatos = new Basemysql();
    $db = $baseDatos->connect();

    // Validar si se ha enviado el formulario para editar o borrar el comentario
    if(isset($_GET['id'])) {
        $id = $_GET['id'];
    }

    // Instancia del modelo Comentario
    $comentario = new Comentario($db);
    $resultado = $comentario->leerComentario($id);    

    if(isset($_POST['editarComentario'])) {
        $nuevoEstado = $_POST['cambiarEstado'];
        $idComentario = $_POST['id'];
        $estado = $_POST['cambiarEstado'];

        $comentario = new Comentario($db);

        // Actualizar el estado del comentario
        if($comentario->actualizarEstado($idComentario, $estado)) {
            $mensaje = "El estado del comentario ha sido actualizado correctamente.";
            header("Location: comentarios.php?mensaje=" . urlencode($mensaje));
            exit();
        } else {
            echo "<script>alert('Error al actualizar el estado del comentario.');</script>";
        }
    }

    if(isset($_POST['borrarComentario'])) {
        $idComentario = $_POST['id'];

        $comentario = new Comentario($db);

        // Borrar el comentario
        if($comentario->borrarComentario($idComentario)) {
            $mensaje = "El comentario ha sido borrado correctamente.";
            header("Location: comentarios.php?mensaje=" . urlencode($mensaje));
            exit();
        } else {
            echo "<script>alert('Error al borrar el comentario.');</script>";
        }
    }

    


    

?>

<div class="row">
          
    </div>

<div class="row">
        <div class="col-sm-6">
            <h3>Editar Comentario</h3>
        </div>            
    </div>
    <div class="row">
        <div class="col-sm-6 offset-3">
        <form method="POST" action=""> 

            <input type="hidden" name="id" value="<?php echo $resultado->id_comentario; ?>">

            <div class="mb-3">
                <label for="texto">Texto</label>   
                <textarea class="form-control" placeholder="Escriba el texto de su artículo" name="texto" style="height: 200px" readonly>
                <?php echo $resultado->comentario; ?>
                </textarea>              
            </div>               

            <div class="mb-3">
                <label for="usuario" class="form-label">Usuario:</label>
                <input type="text" class="form-control" value="<?php echo $resultado->nombre_usuario; ?>" readonly>               
            </div>

            <div class="mb-3">
                <label for="cambiarEstado" class="form-label">Cambiar estado:</label>
                <select class="form-select" name="cambiarEstado" aria-label="Default select example">
                <option value="">--Seleccionar una opción--</option>
                <option value="1">Aprobado</option>
                <option value="0">No Aprobado</option>              
                </select>                 
            </div>  

            <br />
            <button type="submit" name="editarComentario" class="btn btn-success float-left"><i class="bi bi-person-bounding-box"></i> Editar Comentario</button>

            <button type="submit" name="borrarComentario" class="btn btn-danger float-right"><i class="bi bi-person-bounding-box"></i> Borrar Comentario</button>
            </form>
        </div>
    </div>
<?php include("../includes/footer.php") ?>
       