<?php include("includes/header_front.php") ?>


<?php

    $baseDatos = new Basemysql();
    $db = $baseDatos->connect();

    $usuario = new Usuario($db);

    if(isset($_POST['registrarse'])){
        $nombre = $_POST['nombre'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $confirmar_password = $_POST['confirmar_password'];

        if(empty($nombre) || empty($email) || empty($password) || empty($confirmar_password)){
            echo '<div class="alert alert-danger text-center" role="alert">Todos los campos son obligatorios</div>';
        } else if($password !== $confirmar_password){
            echo '<div class="alert alert-danger text-center" role="alert">Las contraseñas no coinciden</div>';
        } else {
            // Verificar si el email ya está registrado
            $usuarios = $usuario->leer();
            $emailRegistrado = false;
            foreach ($usuarios as $u) {
                if ($u->usuario_email === $email) {
                    $emailRegistrado = true;
                    break;
                }
            }

            if ($emailRegistrado) {
                echo '<div class="alert alert-danger text-center" role="alert">El email ya está registrado</div>';
            } else {
                // Registrar el usuario
                $usuario->nombre = $nombre;
                $usuario->email = $email;
                $usuario->password = password_hash($password, PASSWORD_DEFAULT);
                $usuario->rol_id = 2; // Asignar rol de usuario por defecto

                if ($usuario->registrar_usuario($nombre, $email, $password)) {
                    echo '<div class="alert alert-success text-center" role="alert">Usuario registrado exitosamente</div>';
                } else {
                    echo '<div class="alert alert-danger text-center" role="alert">Error al registrar el usuario</div>';
                }
            }
        }
    }

?>

    <div class="container-fluid">
        <h1 class="text-center">Registro de Usuarios</h1>
        <div class="row">
            <div class="col-sm-6 offset-3">
                <div class="card">
                   <div class="card-header">
                        Regístrate para poder comentar
                   </div>
                    <div class="card-body">
                    <form method="POST" action="">

                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre:</label>
                        <input type="text" class="form-control" name="nombre" placeholder="Ingresa el nombre">               
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email:</label>
                        <input type="email" class="form-control" name="email" placeholder="Ingresa el email">               
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password:</label>
                        <input type="password" class="form-control" name="password" placeholder="Ingresa el password">               
                    </div>

                    <div class="mb-3">
                        <label for="confirmarPassword" class="form-label">Confirmar password:</label>
                        <input type="password" class="form-control" name="confirmar_password" placeholder="Ingresa la confirmación del password">            
                    </div>                    

                    <br />
                    <button type="submit" name="registrarse" class="btn btn-primary w-100"><i class="bi bi-person-bounding-box"></i> Registrarse</button>
                    </form>
                    </div>
                </div>
            </div>
        </div>  
         
    </div>
<?php include("includes/footer.php") ?>
       