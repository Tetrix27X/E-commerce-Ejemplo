/* =========================================
   LÓGICA GLOBAL DE LA TIENDA
   ========================================= */

document.addEventListener('DOMContentLoaded', () => {
    
    // --- 1. DROPDOWN DE USUARIO ---
    const dropBtn = document.querySelector('.dropbtn');
    const dropdown = document.querySelector('.dropdown-content');

    // Solo ejecutamos si ambos elementos existen en la página actual
    if (dropBtn && dropdown) {
        // Al hacer click en el botón (icono de usuario)
        dropBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            dropdown.classList.toggle('show');
        });

        // Cerrar al hacer click fuera
        document.addEventListener('click', (e) => {
            if (dropdown.classList.contains('show') && !dropdown.contains(e.target)) {
                dropdown.classList.remove('show');
            }
        });
    }

    // --- 2. OTRAS FUNCIONES GLOBALES (Opcional) ---
    // Aquí puedes meter más lógica que necesites en todo el sitio
});