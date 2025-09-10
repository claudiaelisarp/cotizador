<?php
session_start();
include("sesion.php");  //vefificamos si hay una sesion valida
Validar_Usuario();
//-------------------------//
require("config.php");



?>
<!DOCTYPE html>
<html lang="en">
<head>

  <!-- Basic Page Needs
================================================== -->
  <meta charset="utf-8">
  <title><?php echo $titulo_sistema?></title>
  <!-- Mobile Specific Metas
================================================== -->
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="description" content="Construction Html5 Template">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">

  <!-- Favicon
================================================== -->
 


  <!-- CSS
================================================== -->
  <!-- Bootstrap -->
  <link rel="stylesheet" href="plugins/bootstrap/bootstrap.min.css">
  <!-- FontAwesome -->
  <link rel="stylesheet" href="plugins/fontawesome/css/all.min.css">
  <!-- Animation -->
  <link rel="stylesheet" href="plugins/animate-css/animate.css">
  <!-- slick Carousel -->
  <link rel="stylesheet" href="plugins/slick/slick.css">
  <link rel="stylesheet" href="plugins/slick/slick-theme.css">
  <!-- Colorbox -->
  <link rel="stylesheet" href="plugins/colorbox/colorbox.css">
  
  <link rel="stylesheet" href="css/alertify.core.css" />
  <link rel="stylesheet" href="css/alertify.default.css" id="toggleCSS" />

  <!-- Template styles-- ?v=123 es para forzar el cambio en el navegador> -->
  <?php include   $dir_erp. "/include/header.php"?>



  <script LANGUAGE="JavaScript">
function reset () {
			$("#toggleCSS").attr("href", "css/alertify.default.css");
			alertify.set({
				labels : {
					ok     : "aceptar",
					cancel : "Cancelar"
				},
				delay : 5000,
				buttonReverse : false,
				buttonFocus   : "ok"
			});
		}


</script> 
<style type="text/css">
.highcharts-figure,
.highcharts-data-table table {
    min-width: 320px;
    max-width: 660px;
    margin: 1em auto;
}

.highcharts-data-table table {
    font-family: Verdana, sans-serif;
    border-collapse: collapse;
    border: 1px solid #ebebeb;
    margin: 10px auto;
    text-align: center;
    width: 100%;
    max-width: 500px;
}

.highcharts-data-table caption {
    padding: 1em 0;
    font-size: 1.2em;
    color: #555;
}

.highcharts-data-table th {
    font-weight: 600;
    padding: 0.5em;
}

.highcharts-data-table td,
.highcharts-data-table th,
.highcharts-data-table caption {
    padding: 0.5em;
}

.highcharts-data-table thead tr,
.highcharts-data-table tr:nth-child(even) {
    background: #f8f8f8;
}

.highcharts-data-table tr:hover {
    background: #f1f7ff;
}

.abs-center {
  display: flex;
  align-items: center;
  justify-content: center;
  /*min-height: 100vh;*/
}



</style>
<script src="graficos/code/highcharts.js"></script>
<script src="graficos/code/modules/data.js"></script>
<script src="graficos/code/modules/drilldown.js"></script>
<script src="graficos/code/modules/exporting.js"></script>
<script src="graficos/code/modules/export-data.js"></script>
<script src="graficos/code/modules/accessibility.js"></script>

</head>
<body>
  <div class="body-inner">
    
<!-- Header start -->
  <header id="header" class="header-one">
  <!-- menu usuario -->
  <?php require ($dir_include.'menu_usuario.php'); ?>
  <!-- /menu usuario -->
  <?php include ($dir_include."menu.php");?>
   <!--/ Navigation end -->
</header>
<!--/ Header end -->
<!-- <div class="abs-center">-->

<div class="banner-carousel banner-carousel-1 mb-0">
  <div class="banner-carousel-item" style="background-image:url(images/slider-main/bg1.jpg">
    <div class="row justify-content-md-center">
        <div class="col-md-auto">
                <div id="grafico_ppto"></div>
        </div>
        <div class="col-md-auto">
                    <div id="grafico_np"></div>
        </div>
    </div> <!-- /row justify contend -->

    <div class="row justify-content-md-center">
        <div class="col-md-auto">
                <?php include "graficos/top_productos_ppto.php"?>
        </div>

        <div class="col-md-auto">
                  <?php include "graficos/top_productos_np.php"?>
        </div>  
    </div>     <!-- row -->


  </div> <!-- banner carousel-item -->
</div> <!-- banner.carousel -->

        
  <footer id="footer" class="footer bg-overlay">
  <?php include ($dir_include."footer.php");?>
  </footer><!-- Footer end -->


  <!-- Javascript Files
  ================================================== -->

  <!-- initialize jQuery Library -->
  <script src="plugins/jQuery/jquery.min.js"></script>
  <!-- Bootstrap jQuery -->
  <script src="plugins/bootstrap/bootstrap.min.js" defer></script>
  <!-- Slick Carousel -->
  <!-- <script src="plugins/slick/slick.min.js"></script> -->
  <script src="plugins/slick/slick-animation.min.js"></script>
  <!-- Color box -->
  <script src="plugins/colorbox/jquery.colorbox.js"></script>
  <!-- shuffle -->
  <script src="plugins/shuffle/shuffle.min.js" defer></script>


  <!-- Google Map API Key-->
  <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCcABaamniA6OL5YvYSpB3pFMNrXwXnLwU" defer></script>
  <!-- Google Map Plugin-->
  <script src="plugins/google-map/map.js" defer></script>

  <!-- Template custom -->
  <script src="js/script.js"></script>

  <script src="plugins/alertify/alertify.min.js"></script>
  <script scr="plugins/alertify/jquery-alertify.js"></script>

  </div><!-- Body inner end -->
  </body>

  </html>


  <script LANGUAGE="JavaScript">
$(document).ready(function() {
   //alert("ingresando");
    $.ajax({
    type: "post",
    url: "cron/verificar_bak.php",
    success: function(data) {
      console.log(data);
      var t = data["texto"]; 
      if(data.estado== 'ok'){
       //continua
      } 
      else{
        reset(); //funcion en np y usa plugin alertify
   			alertify.confirm(t+"  ¿Ejecuta el respaldo?", function (e) {
	 			if (e) {
					//alertify.success("Eliminando Nota pedido"+numnp);
            //window.location.href = "cron/respaldos.php", '_blank';
            alert("Debe tener habilitados POP-UPS del dominio y mantener abiertas las ventanas hasta que se descarguen todos los archivos.")
            window.open( "cron/respaldos.php", '_blank');
          };
			});
			return false;
      }
    }
  });  //ajax
//------------------------------------------------------------------------------------//
// });  

 //Grafico
// np

Highcharts.chart('grafico_np', {
    chart: {
        type: 'pie'
    },
    title: {
        text: 'Notas de Pedido del Mes.'
    },
    subtitle: {
        text: '<strong>Pedidos  </strong><br>click para ver detalle. '
    },
    navigation: {
        buttonOptions: {
            enabled: false
        }
    },


    accessibility: {
        announceNewData: {
            enabled: true
        },
        point: {
            //valueSuffix: '%'
        }
    },

    plotOptions: {
        series: {
            dataLabels: {
                enabled: true,
                format: '{point.y:,.0f} '
            }
        }
    },
    legend: {
        enabled: false
    },
		credits: {
        enabled: false
    },

    tooltip: {
        headerFormat: '<span style="font-size:11px">{series.name}</span><br>',
        pointFormat: '<span style="color:{point.color}">{point.name}</span>: <b>{point.y:,.0f}</b> pedidos<br/>'
        
    },

    series: [
        {
            name: "Notas de Pedido ",
            colorByPoint: true,
            data: [
                {
                    name: "Pedidos",
                    y:  <?php include "graficos/pedidos_total.php"?>,
                    drilldown: "np"
                }
            ]
        }
    ],
    drilldown: {
        series: [
            {
                name: "np",
                id: "np",
                data: [
                     <?php include "graficos/np_ejecutivos.php"?>
                    ]
            },
        ]
    }
});

//ppto
Highcharts.chart('grafico_ppto', {
   chart: {
        type: 'pie'
    },
    title: {
        text: 'Presupuestos emitidos en el mes.'
    },
    subtitle: {
        text: 'click para ver detalle por ejecutivo. '
    },
    navigation: {
        buttonOptions: {
            enabled: false
        }
    },


    accessibility: {
        announceNewData: {
            enabled: true
        },
        point: {
            //valueSuffix: '%'
        }
    },

    plotOptions: {
        series: {
            dataLabels: {
                enabled: true,
                format: ' {point.y:,.0f} '
            }
        }
    },
    legend: {
        enabled: false
    },
		credits: {
        enabled: false
    },
   
    tooltip: {
        headerFormat: '<span style="font-size:11px">{series.name}</span><br>',
        /*pointFormat: '<span style="color:{point.color}">{point.name}</span>: <b>{point.y:.0f}</b> emitidos <br/>'*/
        pointFormat: '<span style="color:#000000 !important;">{point.name}</span>: <b>{point.y:.0f}</b> emitidos <br/>'
    },

    series: [
        {
            name: "Presupuestos ",
            colorByPoint: true,
            data: [
                {
                    name: "Cantidad ",
                    y: <?php include "graficos/presupuestos_total.php"?>,
                    drilldown: "ppto"
                },
                
            ]
        }
    ],
    drilldown: {
        series: [
            {
                name: "ppto",
                id: "ppto",
                data: [
                     <?php include "graficos/presupuestos_xejecutivo.php"?>
                    ]
            },
        ]
    }
});

});  

//PRODUCTOS TOP NP


</script>
</body>
</html>