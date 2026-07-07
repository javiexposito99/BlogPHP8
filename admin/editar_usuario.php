<?php include("../includes/header.php") ?>


<?php

    $baseDatos = new Basemysql();
    $db = $baseDatos->connect();

    // Obtener el id del usuario
    $id = isset($_GET['usuario_id']) ? intval($_GET['usuario_id']) : null;

    if ($id === null) {
        die("Error: ID no proporcionado");
    }

    // Instancia del modelo Usuario
    $usuario = new Usuario($db);
    $resultado = $usuario->leer_individualmente($id);
    

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['envioEdicion'])) {
            $usuarioID = $_POST['id'];
            $rolID = $_POST['rol'];
            $nombreUsuario = $_POST['nombre'];
            $emailUsuario = $_POST['email'];

            if (empty($rolID)) {
                echo "<div class='alert alert-danger'>Por favor, selecciona un rol.</div>";
            } else {
                $resultadoEdicion = $usuario->editar_usuario($usuarioID, $nombreUsuario, $emailUsuario, $rolID);

                if ($resultadoEdicion) {
                    echo "<div class='alert alert-success'>Usuario editado correctamente.</div>";
                } else {
                    echo "<div class='alert alert-danger'>Error al editar el usuario.</div>";
                }
            }
        }
    }

    if(isset($_POST['borrarUsuario'])) {
        $idUsuario = $_POST['id'];
        
        $usuario = new Usuario($db);

        $resultadoBorrado = $usuario->borrar($idUsuario);

        if ($resultadoBorrado) {
            $mensaje = "Usuario borrado correctamente.";
            header("Location: usuarios.php?mensaje=" . urlencode($mensaje));
            exit();
        } else {
            $error = "Error, no se puede borrar el usuario.";
        }
    }

?>

    <div class="row">
        <div class="col-sm-6">
            <h3>Editar Usuario</h3>
        </div>            
    </div>
    <div class="row">
        <div class="col-sm-6 offset-3">
        <form method="POST" action="">

            <input type="hidden" name="id" value="<?php echo $resultado->usuario_id; ?>">

            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre:</label>
                <input type="text" class="form-control" name="nombre" id="nombre" placeholder="Ingresa el nombre" 
                value="<?php echo $resultado->usuario_nombre; ?>">              
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email:</label>
                <input type="email" class="form-control" name="email" id="email" placeholder="Ingresa el email" 
                value="<?php echo $resultado->usuario_email; ?>">               
            </div>
            <div class="mb-3">
            <label for="rol" class="form-label">Rol:</label>
            <select class="form-select" aria-label="Default select example" name="rol">
                <option value="">--Selecciona un rol--</option>
                <option value="1" <?php if($resultado->usuario_rol_id == 1) { echo 'selected'; } ?>>Administrador</option>  
                <option value="2" <?php if($resultado->usuario_rol_id == 2) { echo 'selected'; } ?>>Registrado</option>
                             
            </select>             
            </div>          
        
            <br />
            <button type="submit" name="editarUsuario" class="btn btn-success float-left"><i class="bi bi-person-bounding-box"></i> Editar Usuario</button>

            <button type="submit" name="borrarUsuario" class="btn btn-danger float-right"><i class="bi bi-person-bounding-box"></i> Borrar Usuario</button>
            
            <button type="submit" name="envioEdicion" class="btn btn-danger float-right"><i class="bi bi-person-bounding-box"></i> Enviar Edición</button>
            </form>
        </div>
    </div>
<?php include("../includes/footer.php") ?>
       