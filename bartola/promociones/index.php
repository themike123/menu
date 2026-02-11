<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Promociones - Bartola</title>

        <link rel="stylesheet" href="../../css/bootstrap.min.css">
        <link rel="stylesheet" href="../../css/bartola3.css?=v1.01">
        
    </head>
    <body>

    <header class="only-phone">
            <div class="row">

                <div class="col-5">
                <button class="btn-top-options option-neutral" onclick="menuselect('../desayunos/index.php');">DESAYUNOS</button>
                <button class="btn-top-options option-neutral" onclick="menuselect('../bebidas/index.php');">BEBIDAS</button>
                </div>

                <div class="col-2 li-btn-landing text-center" style="margin: auto;">
                <a  href="../../"><img src="../../img/icons/home-run-alpunto.png" alt="Landing"></a>
                </div>

                <div class="col-5">
                <button class="btn-top-options option-neutral" onclick="menuselect('../platillos/index.php');">PLATILLOS</button>
                <button class="btn-top-options option-active" onclick="menuselect('#');">PROMOCIONES</button>
                </div>
                
            </div>

        </header>

        <header class="only-computer" style="padding-bottom:10px">
            <ul class="nav justify-content-center content-opciones">
                <li class="nav-item li-opciones">
                    <a class="nav-link btn-opciones" href="../desayunos/index.php" style="font-family:Museo-700;">DESAYUNOS</a>
                </li>
                <li class="nav-item li-opciones">
                    <a class="nav-link btn-opciones" href="../platillos/index.php" style="font-family:Museo-700;">PLATILLOS</a>
                </li>
                <li class="nav-item li-btn-landing">
                    <a class="nav-link" href="../../"><img src="../../img/icons/home-run-alpunto.png" alt="Landing"></a>
                </li>
                <li class="nav-item li-opciones">
                    <a class="nav-link btn-opciones" href="../bebidas/index.php" style="font-family:Museo-700;">BEBIDAS</a>                    
                </li>
                <li class="nav-item li-opciones-active">
                    <a class="nav-link btn-opciones-active" href="#" style="font-family:Museo-700;">PROMOCIONES</a>                    
                </li>
            </ul>
        </header>


        <section class="container-fluid content-data">
            
            <?php
                $ruta_promociones="../../../menus/bartola/promociones";
                $files_p  = scandir($ruta_promociones);
                $images_p = array();            
                $list_extensiones_p = array('jpg', 'jpeg','png', 'gif');            


                foreach ($files_p as $key => $value) {
                    if( strlen($value) > 1){
                        $temp = explode(".",$value); 
                        if (array_key_exists(1, $temp)) {
                            $extension = strtolower($temp[1]);       
                            if (in_array($extension , $list_extensiones_p)) {   
                                array_push($images_p,$value);                                        
                            }
                        }
                    }
                }                

                foreach ($images_p as $key => $value) {
                    echo '<div class="row"><div class="col-12 text-center sinpadding">';
                    echo '<img class="img-fluid" src="../../../menus/bartola/promociones/'.$images_p[$key].'" >';
                    echo '</div></div>';
                }

            ?>
                
        </section>

        <footer>            
        </footer>

        <!-- Script-->
        <script src="../../js/jquery-3.5.1.min.js"></script>
        <script src="../../js/bootstrap.min.js"></script>        
        <script>
            function menuselect(url){
                window.location = url;
            }
        </script>
    </body>
</html>
