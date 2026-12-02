
document.addEventListener("DOMContentLoaded", function () {

    const formularios = document.querySelectorAll("form");

    formularios.forEach(function (formulario) {
        formulario.addEventListener("submit", function () {
            const boton = formulario.querySelector("button[type='submit']");

            if (boton) {
                boton.disabled = true;
                boton.textContent = "Procesando...";
            }
        });
    });

    const botonesEliminar = document.querySelectorAll(".eliminar");

    botonesEliminar.forEach(function (boton) {
        boton.addEventListener("click", function (event) {
            if (!confirm("¿Estás seguro de realizar esta acción?")) {
                event.preventDefault();
            }
        });
    });

});
