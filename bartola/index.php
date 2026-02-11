<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Menú - Bartola</title>

        <link rel="stylesheet" href="../css/bootstrap.min.css">
        <link rel="stylesheet" href="../css/bartola3.css?=<?= time(); ?>">
        
    </head>
    <body id="main-body-bartola">

        <header>
            <ul class="nav justify-content-center content-opciones">
                <!--li class="nav-item li-btn-opciones1">
                    <a class="nav-link btn-alimentos" href="#">ALIMENTOS</a>
                </li-->
                <li class="li-btn-landing mt-3 mb-3">
                    <a href="../"><img src="../img/icons/home-run-alpunto.png" alt="Landing"></a>
                </li>
                <!--li class="nav-item li-btn-opciones2">
                    <a class="nav-link btn-bebidas " href="bebidas/">BEBIDAS</a>                    
                </li-->
            </ul>
        </header>


        <section class="container-fluid" >
            
            <div class="row">

              <div class="col-12 text-center">

                <div class="card mt-5 pt-5 mr-4 ml-4" id="container-options-bartola">

                  <div class="card-body">
                      
                    <p class="menu-bartola" onclick="menuselect('desayunos/index.php');" style="font-family: Museo-700;"><strong>DESAYUNOS</strong></p>
                    <p class="menu-bartola" onclick="menuselect('platillos/index.php');" style="font-family: Museo-700;"><strong>PLATILLOS</strong></p>
                    <p class="menu-bartola" onclick="menuselect('bebidas/index.php');" style="font-family: Museo-700;"><strong>BEBIDAS</strong></p>
                    <p class="menu-bartola" onclick="menuselect('promociones/index.php');" style="font-family: Museo-700;"><strong>PROMOCIONES</strong></p>
                  </div>
                </div>
              </div>

            </div>
                
        </section>

        <footer>            
        </footer>

        <!-- Script-->
        <script src="../js/jquery-3.5.1.min.js"></script>
        <script src="../js/bootstrap.min.js"></script>
        <script>
            function menuselect(url){
                window.location = url;                
            }
        </script>
    </body>
</html>
