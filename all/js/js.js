console.log('Archivo js.js cargado correctamente');

$(document).on("click", ".btnEliminarOferta", function() {
  var cod_oferta = $(this).attr("cod_oferta");

  Swal.fire({
    title: "¿Estás seguro que deseas eliminar la oferta?",
    text: "¡No podrás recuperar la oferta que elimines!",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    confirmButtonText: "Sí, eliminar"
  }).then((result) => {
    if (result.isConfirmed) {
      window.location = 'index.php?ruta=paneladmin&cod_oferta=' + cod_oferta;
    }
  });
});

$(document).on("click", ".btnEliminarUsuario", function() {
  var cod_usuario = $(this).attr("cod_usuario");

  Swal.fire({
    title: "¿Estás seguro que deseas eliminar el usuario?",
    text: "¡No podrás recuperar el usuario que elimines!",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    confirmButtonText: "Sí, eliminar"
  }).then((result) => {
    if (result.isConfirmed) {
      window.location = 'index.php?ruta=paneladmin&cod_usuario=' + cod_usuario;
    }
  });
});



$(document).on("click",".btnEliminarReserva", function(){
  var cod_usuario = $(this).attr("cod_usuario");

Swal.fire({
    title: "¿Estas Seguro que deseas cancelar esta reserva?",
    text: "¡No podras recuperarla!",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    confirmButtonText: "Si, cancelar"
  }).then((result) => {
    if (result.isConfirmed) {      
      window.location = 'index.php?ruta=vermisreservas&cod_reserva='+cod_reserva;
    }
  });
})

// $(document).on("click",".btnEditarUsuario", function(){
//   var cod_usuario = $(this).attr("cod_usuario");
  
//   var datos = new FormData();
//   datos.append("cod_usuario", cod_usuario);
//   console.log("URL AJAX:", "../all/ajax/usuarios.ajax.php");
//   $.ajax({
//     url:"../all/ajax/usuarios.ajax.php",
//     method:"POST",
//     data: datos,
//     cache: false,
//     contentType: false,
//     processData: false,
//     dataType:"json",
//     success: function(respuesta){
//        console.log("respuesta", respuesta)
//        $("#nombre").val(respuesta["nombre"]);
//     } 
//   });
// });

