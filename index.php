<!DOCTYPE html>
<?php

    $style_new = 'background:red';

?>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Menú</title>

        <link rel="stylesheet" href="css/bootstrap.min.css">
        <link rel="stylesheet" href="css/style.css?=v1.01">
        <style>
            .decembrinas{
                background:green;
                border: 1px solid white;            
                padding: .4rem 1rem .4rem 1rem;
                text-decoration: none;
                color: red;
                /*border-radius: .5em;*/
                font-size:1.3rem;
                font-weight:bold;


                         
                box-shadow: inset 0 0 20px rgba(49, 138, 172, 0.5), 0 0 20px rgba(49, 138, 172, 0.4);
                outline-color: rgba(49, 138, 172, 0);
                outline-offset: 80px;
                text-shadow: 1px 1px 6px #fff; 
            }
            
            .decembrinas:hover{
                text-decoration:none;
                color:white;
                /*text-decoration:none;
                color: red;
                box-shadow: inset 0 0 20px rgba(49, 138, 172, 0.5), 0 0 20px rgba(49, 138, 172, 0.4);
                outline-color: rgba(49, 138, 172, 0);
                outline-offset: 80px;
                text-shadow: 1px 1px 6px #fff;*/
            }
            
        </style>
    </head>
    <body>        

        <header class="container">
            <div class="row">
                <div class="col-lg-4  col-md-4 text-left plato-cabecera">
                    <img  src="img/cabecera-platillo2.png" alt="">
                </div>
                <div class="col-lg-8  col-md-8 texto-cabecera">
                
                    <p id="first-text" class="text-right">En Grupo Gastrónimico Tomás Inn la <strong>prioridad eres tú</strong>, <br> por tal motivo te presentamos nuestra carta digital como <br> parte de las medidas de higiene y sanitarias para cuidar tu salud</p>
                    <p id="first-textmd" class="text-right">En Grupo Gastrónimico Tomás Inn <br> la <strong>prioridad eres tú</strong>, por tal motivo te <br> presentamos nuestra carta digital como parte <br> de las medidas de higiene y sanitarias para cuidar tu salud</p>
                    <p id="first-textsm" class="text-right">En Grupo Gastrónimico Tomás Inn <br> la <strong>prioridad eres tú</strong>, por tal motivo te <br> presentamos nuestra carta digital como parte <br> de las medidas de higiene y sanitarias para cuidar tu salud</p>

                    <p class="daclick">Da click en el botón para visualizar la carta de la sucursal en donde te encuentres, o si lo prefieres descarga la carta para ordenar a domicilio.</p>

                </div>
            </div>
        </header>

        <section class="container">
            <div class="row">
                <div class="col-lg-12 text-center">

                        <div class="menu-title">
                            <p>CARTA DIGITAL</p>
                        </div>

                        <div class="description">
                            <p> "El placer de comer y beber por el mismo precio"</p>
                        </div>

                        <div class="leyenda">
                            <p>Nuestros mejores platillos a un click de distancia</p>
                        </div>                      
                        
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-3 col-md-6 col-sm-6 text-center col-menu">
                    <div class="img-wt-menu">
                        <a class="show" href="tomas-inn">Ver menú</a>
                        <br>
                        <img id="logo-tomasinn" class="img-fluid " src="img/Tomas-Innsamall.png" alt="">
                        <div class="opciones-ocultas">
                            <div class="spacing-10"></div>                            
                            <a href="tomas-inn/promociones/" class="download" style="<?php echo $style_new; ?>">Ver promociones</a>
                            <div class="spacing-20"></div>
                            <a class="orden-whatsapp" href="https://bit.ly/3fLtSvg"><img src="img/whatsapp.png" alt="" style="height: 1.2rem">  Ordena aquí</a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 col-sm-6 text-center col-menu">
                    <div class="img-wt-menu">
                        <a class="show" href="paseo">Ver menú</a>
                        <br>
                        <img id="logo-paseo" class="img-fluid " src="img/Paseosmall.png" alt="">
                        <div class="opciones-ocultas">
                            <div class="spacing-10"></div>  
                            <a href="paseo/promociones/" class="download" href="#" style="<?php echo $style_new; ?>">Ver promociones</a>
                            <div class="spacing-20"></div>
                            <a class="orden-whatsapp" href="https://bit.ly/3g1F5rV"><img src="img/whatsapp.png" alt="" style="height: 1.2rem"> Ordena aquí</a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 col-sm-6 text-center col-menu">
                    <div class="img-wt-menu">
                        <a class="show" href="bartola">Ver menú</a>
                        <br>
                        <img id="logo-bartola" class="img-fluid " src="img/laBartolasmall.png" alt="">
                        <div class="opciones-ocultas">
                            <div class="spacing-10"></div>  
                            <a href="bartola/promociones/" class="download" href="#" style="<?php echo $style_new; ?>">Ver promociones</a>
                            <div class="spacing-20"></div>
                            <a class="orden-whatsapp" href="https://bit.ly/3dCe6kW"><img src="img/whatsapp.png" alt="" style="height: 1.2rem"> Ordena aquí</a>
                        </div>
                    </div>                    
                </div>

                <div class="col-lg-3 col-md-6 col-sm-6 text-center col-menu">
                    <div class="img-wt-menu">
                        <a class="show" href="alpunto">Ver menú</a>
                        <br>
                        <img id="logo-alpunto" class="img-fluid " src="img/alPuntosmall.png" alt="">
                        <div class="opciones-ocultas">
                            <div class="spacing-10"></div>  
                            <a href="alpunto/promociones/" class="download" href="#" style="<?php echo $style_new; ?>">Ver promociones</a>
                            <div class="spacing-20"></div>
                            <a class="orden-whatsapp" href="https://bit.ly/3drkOtZ"><img src="img/whatsapp.png" alt="" style="height: 1.2rem"> Ordena aquí</a>
                        </div>
                    </div>                    
                </div>  

            </div>

            <div class="row col-message hidde-element">
                <div class="col-12 text-center">
                    <div class="message">
                        <br>            
                        <p><i>Revisa nuestras <strong>promociones</strong> y ordena desde la comodidad de tu hogar</i></p>
                        <br>
                    </div>  
                </div>
            </div>

            <div class="row hidde-element">
                <div class="col-3 text-center">
                    <div class="img-wt-menu">
                        <a href="tomas-inn/promociones/" class="download" href="#" style="<?php echo $style_new; ?>">Ver promociones</a>
                        <div class="spacing-30"></div>  
                        <a class="orden-whatsapp" href="https://bit.ly/3fLtSvg"><img src="img/whatsapp.png" alt="" style="height: 1.2rem">  Ordena aquí</a>
                    </div>  
                </div>

                <div class="col-3 text-center">
                    <div class="img-wt-menu">
                        <a href="paseo/promociones/" class="download" href="#" style="<?php echo $style_new; ?>">Ver promociones</a>
                        <div class="spacing-30"></div>
                        <a class="orden-whatsapp" href="https://bit.ly/3g1F5rV"><img src="img/whatsapp.png" alt="" style="height: 1.2rem"> Ordena aquí</a>
                    </div>  
                </div>

                <div class="col-3 text-center">
                    <div class="img-wt-menu">
                        <a href="bartola/promociones/" class="download" href="#" style="<?php echo $style_new; ?>">Ver promociones</a>
                        <div class="spacing-30"></div>
                        <a class="orden-whatsapp" href="https://bit.ly/3dCe6kW"><img src="img/whatsapp.png" alt="" style="height: 1.2rem"> Ordena aquí</a>
                    </div>  
                </div>

                <div class="col-3 text-center">
                    <div class="img-wt-menu">
                        <a href="alpunto/promociones/" class="download" href="#" style="<?php echo $style_new; ?>">Ver promociones</a>
                        <div class="spacing-30"></div>
                        <a class="orden-whatsapp" href="https://bit.ly/3drkOtZ"><img src="img/whatsapp.png" alt="" style="height: 1.2rem"> Ordena aquí</a>
                    </div>  
                </div>
            </div>
                        
        </section>

        <section class="container" id="plato-footer-onlysm">
            <div class="row">
                <div class="col-6">
                    
                </div>
                <div class="col-6 content-plato-footer text-right">
                    <img class="" src="img/plato-footer.png" alt="">                    
                </div>
            </div>
        </section>

        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <br><br><br>
                    <a href="menudecembrino/" class="decembrinas" href="#"><i>MENÚS DECEMBRINOS GGT</i></a>
                </div>
            </div>
        </div>

        <footer class="container">
            <div class="row">
                <div class="col-lg-6 col-md-7 col-sm-7 col-xs-12 logo-footer">
                    <img class="logo" src="img/logo.png" alt="LOGO" >
                    <p>Siguenos en nuestras redes sociales 
                        <a href="https://www.facebook.com/GGTomasinn/" target="_blank">
                            <img class="enlace-social" src="img/facebook.png?v1.1" alt="">
                        </a>
                        <a href="https://www.instagram.com/ggtomasinn/" target="_blank">
                            <img class="enlace-social" src="img/instagram.png" alt="">
                        </a>
                    </p>
                </div>
                <div id="content-plato-footer-firts" class="col-lg-6 col-md-5 col-sm-5 content-plato-footer text-right">
                    <img class="" src="img/plato-footer.png" alt="">                    
                </div>
            </div>
        </footer>


        <!-- Script-->
        <script src="js/jquery-3.5.1.min.js"></script>
        <script src="js/bootstrap.min.js"></script>                
    </body>
</html>