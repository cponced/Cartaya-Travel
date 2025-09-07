
var Toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 3000
  });

function RegistroCorrecto(){
      Toast.fire({
        icon: 'success',
        title: 'Registro Exitoso'
      });
}
function RegistroRepetido(){
        Toast.fire({
          icon: 'error',
          title: 'Registro Duplicado'
        });
}
function RegistroOfertaEliminado(){
    Toast.fire({
      icon: 'error',
      title: 'Registro eliminado con exito'
    });
}
function RegistroOfertaCorrecto(){
  Toast.fire({
    icon: 'success',
    title: 'Registro Exitoso'
  });
}
function RegistroOfertaRepetido(){
    Toast.fire({
      icon: 'error',
      title: 'Registro Duplicado'
    });
}
function RegistroOfertaEliminado(){
Toast.fire({
  icon: 'error',
  title: 'Registro eliminado con exito'
});
}