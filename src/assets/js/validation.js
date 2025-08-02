const validarFormulario = () => {
    const nombre = document.getElementById('nombre').value;
    const email = document.getElementById('email').value;
    const sexo = document.querySelector('input[name="sexo"]:checked');
    const area = document.getElementById('area_id').value;
    const roles = document.querySelectorAll('input[name="roles[]"]:checked');
    
    if (nombre.length < 3) {
        alert('El nombre debe tener al menos 3 caracteres');
        return false;
    }
    
    if (!/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/.test(email)) {
        alert('Ingrese un email válido');
        return false;
    }
    
    if (!sexo) {
        alert('Seleccione un sexo');
        return false;
    }
    
    if (area === '') {
        alert('Seleccione un área');
        return false;
    }
    
    if (roles.length === 0) {
        alert('Seleccione al menos un rol');
        return false;
    }
    
    return true;
}