<?php include("../includes/header.php") ?>

<?php
    //Intancias de la base de datos y la conexión
    $baseDatos = new Basemysql();   
    $db = $baseDatos->connect();

    // Validar si se envio el id
    if(isset($_GET['id'])){
        $id=$_GET['id'];
    }
    // Instancia el objeto
    $articulo = new Articulo($db);
    // Obtener el artículo individual
    $resultado = $articulo->obtenerArticuloIndividual($id);

    if(isset($_POST['editarArticulo'])){

        $idArticulo = $_POST['id'];
        $titulo = $_POST['titulo'];
        $texto = $_POST['texto'];
        // Validador de imagen
        if($_FILES['imagen']['error'] >= 0){

            if($titulo == "" || $texto == ""){
                // El archivo se ha movido correctamente
                echo "Error, algunos campos están vacios.";
            } else {
                $articulo = new Articulo($db);
                $newImagen = "";
                
                if($articulo->actualizarArticulo($idArticulo, $titulo, $newImagen, $texto)){
                    $mensaje = "Artículo actualizado correctamente.";
                    header("Location: articulos.php?mensaje=" . urlencode($mensaje));
                    exit();
                } else {
                    $error = "Error al actualizar el artículo.";
                }

            }

        } else {
            if(empty($titulo) || $titulo == '' || empty($texto) || $texto == ''){
                // El archivo se ha movido correctamente
                echo "Error, algunos campos están vacios.";
            } else {
                
                $image = $_FILES['imagen']['name'];
                $imageArr = explode('.', $image);
                $rand = rand(1000, 9999);
                $newImagen = $imageArr[0] . "_" . $rand . "." . $imageArr[1];
                $rutaFinal = "img/articulos/" . $newImagen;
                move_uploaded_file($_FILES['imagen']['tmp_name'], $rutaFinal);

                $articulo = new Articulo($db);
                if($articulo->actualizarArticulo($idArticulo, $titulo, $newImagen, $texto)){
                    $mensaje = "Artículo actualizado correctamente.";
                    header("Location: articulos.php?mensaje=" . urlencode($mensaje));
                    exit();
                } else {
                    $error = "Error al actualizar el artículo.";
                }

            }




        }

    }

    if(isset($_POST['borrarArticulo'])){

        $idArticulo = $_POST['id'];
        $articulo = new Articulo($db);
        if($articulo->borrarArticulo($idArticulo)){
            $mensaje = "Artículo borrado correctamente.";
            header("Location: articulos.php?mensaje=" . urlencode($mensaje));
            
        } else {
            $error = "Error al borrar el artículo.";
        }

    }





?>


<div class="row">
    <div class="col-sm-12">
        <?php if(isset($error)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong><?php echo $error; ?></strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>           
    </div>
</div>

<div class="row">
        <div class="col-sm-6">
            <h3>Editar Artículo</h3>
        </div>            
    </div>
    <div class="row">
        <div class="col-sm-6 offset-3">
        <form method="POST" action="" enctype="multipart/form-data">

            <input type="hidden" name="id" value="<?php echo $resultado['id']; ?>">

            <div class="mb-3">
                <label for="titulo" class="form-label">Título:</label>
                <input type="text" class="form-control" name="titulo" id="titulo" value="<?php echo $resultado['titulo']; ?>">               
            </div>

            <div class="mb-3">
                <img class="img-fluid img-thumbnail" src="<?php echo RUTA_FRONT . "img/articulos/" . $resultado['imagen']; ?>">
            </div>

            <div class="mb-3">
                <label for="imagen" class="form-label">Imagen:</label>
                <input type="file" class="form-control" name="imagen" id="imagen" placeholder="Selecciona una imagen">               
            </div>
            <div class="mb-3">
                <label for="texto">Texto</label>   
                <textarea class="form-control" placeholder="Escriba el texto de su artículo" name="texto" style="height: 200px">
               <?php echo $resultado['texto']; ?>
                </textarea>              
            </div>          
        
            <br />
            <button type="submit" name="editarArticulo" class="btn btn-success float-left"><i class="bi bi-person-bounding-box"></i> Editar Artículo</button>

            <button type="submit" name="borrarArticulo" class="btn btn-danger float-right"><i class="bi bi-person-bounding-box"></i> Borrar Artículo</button>
            </form>
        </div>
    </div>
<?php include("../includes/footer.php") ?>