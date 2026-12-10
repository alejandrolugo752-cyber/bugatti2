const formulario = document.getElementById("formularioBugatti");

if (formulario) {
    formulario.addEventListener("submit", function (evento) {
        const modelo = document.getElementById("modelo").value.trim();
        const motor = document.getElementById("motor").value.trim();
        const categoria = document.getElementById("categoria").value.trim();
        const color = document.getElementById("color").value.trim();
        const precio = parseFloat(document.getElementById("precio").value);

        if (modelo === "" || motor === "" || categoria === "" || color === "" || isNaN(precio) || precio <= 0) {
            evento.preventDefault();
            alert("Completa todos los campos obligatorios y asegúrate de que el precio sea mayor a 0.");
            return;
        }

        alert("Datos validados. Guardando modelo Bugatti en la base de datos...");
    });
}

function enfocarModelo() {
    const campoModelo = document.getElementById("modelo");
    if (campoModelo) {
        campoModelo.scrollIntoView({ behavior: "smooth" });
        campoModelo.focus();
    }
}

function mostrarDialogoInfo() {
    alert("Sistema Bugatti Molsheim activo • Operaciones SELECT, INSERT, UPDATE y DELETE listas.");
}

function confirmarEliminacion(nombreModelo) {
    return confirm("¿Seguro que deseas eliminar el registro '" + nombreModelo + "' de la base de datos?");
}