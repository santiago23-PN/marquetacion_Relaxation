<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Tarea1U4</title>
    <link rel="stylesheet" href="estilo.css" />
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
  </head>
  <body>
    <?php 
    include("arriba.php")?>
    <?php 
    include("menu.php")?>
    <div class="contenedor_we">
      <h2 class="tituloprincipal1">Request now</h2>
    </div>
    <br /><br /><br />
    <div class="contenedor_info1">
      <h3>Beautifully designed, print-ready massage gift certificate</h3>
      <br />
      <p>Leave your personal data, phone, select the desirable service</p>
      <p>and suitable time. Leave a request and check the email.</p>
    </div>
    <br /><br />
    <div class="contenedor_formulario">
      <form
        action="loquesea.html"
        id="formularioid"
        name="formulariocon"
        method="get"
      >
        <div class="contenedor_input">
          <input type="text" id="email" placeholder="Enter your email:" />
          <input type="text" id="services" placeholder="Select services:" />
        </div>
        <div class="contenedor_input">
          <input type="tel" id="telefono" placeholder="Enter your phone:" />
          <input type="text" id="time" placeholder="Select time:" />
        </div>
        <button type="submit" id="btn_enviar">Leave a Request</button>
      </form>
    </div>
    <script>
      $(document).ready(function () {
        $("#btn_enviar").click(function (event) {
          event.preventDefault();

          // Validar email: no vacío, contiene '@' y termina en '@gmail.com'
          var email = $("#email").val().trim();
          if (
            email === "" ||
            email.indexOf("@") === -1 ||
            !email.endsWith("@gmail.com")
          ) {
            alert(
              "El correo debe contener '@', no estar vacío y ser de Gmail (terminar en '@gmail.com')"
            );
            $("#email").focus();
            return false;
          }

          // Validar servicios
          if ($("#services").val().trim() === "") {
            alert("Selecciona un servicio");
            $("#services").focus();
            return false;
          }

          // Validar teléfono
          if ($("#telefono").val().trim() === "") {
            alert("Ingresa tu teléfono");
            $("#telefono").focus();
            return false;
          }

          // Validar tiempo
          if ($("#time").val().trim() === "") {
            alert("Selecciona un horario");
            $("#time").focus();
            return false;
          }

          // Si pasa todas las validaciones, enviar el formulario
          $("#formularioid").submit();
        });
      });
    </script>
    <br /><br /><br /><br />
    <?php 
    include("abajo.php")?>
  </body>
</html>
