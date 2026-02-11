<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Menú - Bartola</title>

        <link rel="stylesheet" href="../../css/bootstrap.min.css">
        <link rel="stylesheet" href="../../css/bartola3.css?=v1.01">
        
    </head>
    <body>
    
        <div class="modal fade" id="modalPromociones" tabindex="-1" role="dialog" aria-labelledby="modalPromocionesTitle" aria-hidden="true">
          <div class="modal-dialog modal-md" role="document">
            <div class="modal-content">

              <!--div class="modal-header">                
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div-->

              <div class="modal-body text-center">
                <?php
                  $ruta="../../../menus/bartola/promociones";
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
                      echo '<img loading="lazy" src="../../../menus/bartola/promociones/'.$images[$key].'" alt="PROMOCIONES" class="img-fluid">';
                  }
                ?> 
                               
              </div>

              <div class="modal-footer">

                <button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>                
              </div>
            </div>
          </div>
        </div>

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
                <button class="btn-top-options option-active" onclick="menuselect('#');">PLATILLOS</button>
                <button class="btn-top-options option-neutral" onclick="menuselect('../promociones/index.php');">PROMOCIONES</button>
                </div>
                
            </div>

        </header>

        <header class="only-computer" style="padding-bottom:10px">
            <ul class="nav justify-content-center content-opciones">
                <li class="nav-item li-opciones">
                    <a class="nav-link btn-opciones" href="../desayunos/index.php" style="font-family:Museo-700;">DESAYUNOS</a>
                </li>
                <li class="nav-item li-opciones-active">
                    <a class="nav-link btn-opciones-active" href="#" style="font-family:Museo-700;">PLATILLOS</a>
                </li>
                <li class="nav-item li-btn-landing">
                    <a class="nav-link" href="../../"><img src="../../img/icons/home-run-alpunto.png" alt="Landing"></a>
                </li>
                <li class="nav-item li-opciones">
                    <a class="nav-link btn-opciones" href="../bebidas/index.php" style="font-family:Museo-700;">BEBIDAS</a>                    
                </li>
                <li class="nav-item li-opciones">
                    <a class="nav-link btn-opciones" href="../promociones/index.php" style="font-family:Museo-700;">PROMOCIONES</a>                    
                </li>
            </ul>
        </header>


        <section class="container-fluid content-data">
            
            <?php
                $ruta_promociones="../../../menus/bartola/platillos";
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
                    echo '<img lazy class="img-fluid" src="../../../menus/bartola/platillos/'.$images_p[$key].'" >';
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
        <script>
            $(document).ready(function(){            
              
              <?php 
                if ( count($images) > 0  ) {
              ?>
                setTimeout(function(){ $('#modalPromociones').modal({
                  show: true
                }); }, 1000);
              <?php                  
                }
              ?>

            });
        </script>
    </body>
</html>
