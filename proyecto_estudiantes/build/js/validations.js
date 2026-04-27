function validarFormulario() {

    let nombre = document.querySelector("[name='nombre']").value.trim();
    let correo = document.querySelector("[name='correo']").value.trim();
    let matricula = document.querySelector("[name='matricula']").value.trim();
    let telefono = document.querySelector("[name='telefono']").value.trim();
    let promedio = document.querySelector("[name='promedio']").value.trim();

    // Expresiones regulares
    let regexNombre = /^[A-Za-zÁÉÍÓÚáéíóúñÑ\s]{3,50}$/;
    let regexCorreo = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    let regexMatricula = /^[0-9]{5,10}$/;
    let regexTelefono = /^[0-9]{10}$/;
    let regexPromedio = /^(10|[0-9](\.[0-9]{1,2})?)$/;

    // Validación nombre
    if (!regexNombre.test(nombre)) {
        alert("Nombre inválido (solo letras, mínimo 3 caracteres)");
        return false;
    }

    // Validación correo
    if (!regexCorreo.test(correo)) {
        alert("Correo inválido");
        return false;
    }

    // Validación matrícula
    if (!regexMatricula.test(matricula)) {
        alert("La matrícula debe tener entre 5 y 10 números");
        return false;
    }

    // Validación teléfono (opcional pero si se llena debe ser válido)
    if (telefono !== "" && !regexTelefono.test(telefono)) {
        alert("El teléfono debe tener 10 dígitos");
        return false;
    }

    // Validación promedio
    if (promedio !== "" && !regexPromedio.test(promedio)) {
        alert("El promedio debe estar entre 0 y 10");
        return false;
    }

    return true;
}