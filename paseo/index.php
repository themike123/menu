<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Menú - Paseo</title>

        <link rel="stylesheet" href="../css/bootstrap.min.css">
        <link rel="stylesheet" href="../css/paseo.css?=v1.01">
        
    </head>
    <body>
        <!--header>
            <nav class="navbar fixed-top navbar-light bg-light">
                <ul class="nav navbar-nav text-nowrap flex-row mx-md-auto order-1 order-md-2">
                    <li class="nav-item">
                        <a class="nav-link" href="../"><strong>Carta Digital</strong></a>
                    </li>
                </ul>
            </nav>
        </header-->
        <header>
            <ul class="nav justify-content-center content-opciones">
                <li class="nav-item li-btn-opciones1">
                    <a class="nav-link btn-alimentos" href="#">ALIMENTOS</a>
                </li>
                <li class="nav-item li-btn-landing">
                    <a class="nav-link" href="../"><img src="../img/icons/home-run-paseo.png" alt="Landing"></a>
                </li>
                <li class="nav-item li-btn-opciones2">
                    <a class="nav-link btn-bebidas " href="bebidas/">BEBIDAS</a>                    
                </li>
            </ul>
        </header>

        <section class="container-fluid">
            
            <?php
                $ruta="../../menus/paseo";        
                $files  = scandir($ruta);
                $images = array();            
                $list_extensiones = array('jpg', 'jpeg','png', 'gif');


                foreach ($files as $key => $value) {                
                    if( strlen($value) > 1){
                        $temp = explode(".",$value); 
                        if (array_key_exists(1, $temp)) {
                            $extension = strtolower($temp[1]);       
                            if (in_array($extension , $list_extensiones)) {   
                                array_push($images,$value);                                                   
                            }
                        }
                    }
                }

                foreach ($images as $key => $value) {
                    echo '<div class="row"><div class="col-12 text-center sinpadding">';
                    echo '<img class="img-fluid" src="../../menus/paseo/'.$images[$key].'" >';
                    echo '</div></div>';
                }

            ?>
                
        </section>

        <footer>
            
        </footer>

        <!-- Script-->
        <script src="../js/jquery-3.5.1.min.js"></script>
        <script src="../js/bootstrap.min.js"></script>
                
    </body>
</html>
