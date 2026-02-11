<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Menú - TomasInn</title>

        <link rel="stylesheet" href="../css/bootstrap.min.css">
        <link rel="stylesheet" href="../css/tomasinn.css?=v1.01">
        
    </head>
    <body>

    <div class="modal fade" id="modalPromociones" tabindex="-1" role="dialog" aria-labelledby="modalPromocionesTitle" aria-hidden="true">
          <div class="modal-dialog modal-md" role="document">
            <div class="modal-content">

              <div class="modal-body text-center">
                <?php
                  $ruta_p="../../menus/tomasinn/promociones";
                  $files_p  = scandir($ruta_p);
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
                      echo '<img loading="lazy" src="../../menus/tomasinn/promociones/'.$images_p[$key].'" alt="PROMOCIONES" class="img-fluid">';
                  }
                ?> 
                               
              </div>

              <div class="modal-footer">

                <button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>                
              </div>
            </div>
          </div>
        </div>

        <header>
            <ul class="nav justify-content-center content-opciones">
                <li class="nav-item li-btn-opciones1">
                    <a class="nav-link btn-alimentos" href="#">ALIMENTOS</a>
                </li>
                <li class="nav-item li-btn-landing">
                    <a class="nav-link" href="../"><img src="../img/icons/home-run-alpunto.png" alt="Landing"></a>
                </li>
                <li class="nav-item li-btn-opciones2">
                    <a class="nav-link btn-bebidas " href="bebidas/">BEBIDAS</a>                    
                </li>
            </ul>
        </header>

        <section class="container-fluid">
            
            <?php
                $ruta="../../menus/tomasinn";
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
                    echo '<img class="img-fluid" src="../../menus/tomasinn/'.$images[$key].'" >';
                    echo '</div></div>';
                }

            ?>
                
        </section>        

        <footer>
            
        </footer>

        <!-- Script-->
        <script src="../js/jquery-3.5.1.min.js"></script>
        <script src="../js/bootstrap.min.js"></script>
        <script>
            $(document).ready(function(){            
              
              <?php 
                if ( count($images_p) > 0  ) {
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
