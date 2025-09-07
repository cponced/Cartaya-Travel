$(document).on("click", ".btnEditarUsuario", function() {
    var cod_usuario = $(this).attr("cod_usuario");
  
    var datos = new FormData();
    datos.append("cod_usuario", cod_usuario);
  
    $.ajax({
      url: "ajax/usuarios.ajax.php",
      method: "POST",
      data: datos,
      cache: false,
      contentType: false,
      processData: false,
      dataType: "json",
      success: function(respuesta) {
        console.log("respuesta", respuesta); 
  
        if (respuesta && respuesta.length > 0) { 
          var usuario = respuesta[0]; 
  
          $("#editarNombre").val(usuario.nombre);
          $("#editarEmail").val(usuario.email);
          $("#editarPais").val(usuario.pais);
          $("#editarFecha_nacimiento").val(usuario.fecha_nacimiento);
          $("#editarTelefono").val(usuario.telefono);
          $("#editarUsuario").val(usuario.usuario);
          // Otros campos si son necesarios
          // $("#editarDni").val(usuario.dni);
          // $("#editarDireccion").val(usuario.direccion);
        } else {
          console.error("Respuesta vacía o inválida");
        }
      },
      error: function(xhr, status, error) {
        console.error("AJAX Error: ", status, error);
      }
    });
  });
  