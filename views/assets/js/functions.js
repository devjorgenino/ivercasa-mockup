function tipo(tipo) {
    if(tipo==1){
        $("#av").val('1');
        $("#alquiler").attr("class", "btn btn-light btn-alquiler");
        $("#venta").attr("class", "btn btn-dark btn-venta");
    }else{
        $("#av").val('2');
        $("#venta").attr("class", "btn btn-light btn-alquiler");
        $("#alquiler").attr("class", "btn btn-dark btn-venta");
    }
}
function  buscarCasa() {
    // console.log('buscando.....');
    // console.log($('select[id=tipo]').val()+'tipo de busquedaa');
    // console.log($("#av").val()+'alquiler/venta');
    // console.log($("#buscar").val()+'buscar');
    var text=$("#buscar").val();
    var av=$("#av").val();
    var tipo=$('select[id=tipo]').val()

    setTimeout(() => {
        console.log('enviar');
        window.location.href = "destacados.php?text="+text+"&av="+av+"&tipo="+tipo;
    }, 200);

}


