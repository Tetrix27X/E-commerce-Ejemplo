<?php include "includes/header.php"; ?>

<main class="container" style="margin-top: 50px; max-width: 600px; min-height: 70vh;">
    <div style="text-align: center; margin-bottom: 30px;">
        <h1 style="font-size: 2rem; font-weight: 800; color: #1e293b;">Centro de Soporte</h1>
        <p style="color: #64748b;">¿En qué podemos ayudarte hoy?</p>
    </div>

    <?php if (isset($_GET['enviado'])): ?>
        <div style="background: #dcfce7; color: #166534; padding: 15px; border-radius: 12px; text-align: center; margin-bottom: 20px; font-weight: 600;">
            <i class="fas fa-check-circle"></i> ¡Mensaje enviado con éxito! Nos contactaremos pronto.
        </div>
    <?php endif; ?>

    <div style="background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); border: 1px solid #f1f5f9;">
        <form action="enviar_soporte.php" method="POST">
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #475569;">Asunto del problema</label>
                <select name="asunto" id="asunto-soporte" required style="width: 100%; padding: 12px; border-radius: 10px; border: 1px solid #e2e8f0; outline: none; font-size: 1rem;">
                    <option value="" disabled selected>Selecciona una opción...</option>
                    <option value="Problema con un pago">Problema con un pago</option>
                    <option value="Estado de mi envío">Estado de mi envío</option>
                    <option value="Devolución o Reembolso">Devolución o Reembolso</option>
                    <option value="Error técnico en la web">Error técnico en la web</option>
                    <option value="Otro">Otro (especificar abajo)</option>
                </select>
            </div>

            <div id="campo-especificar" style="display: none; margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #475569;">Por favor, especifica:</label>
                <input type="text" name="asunto_extra" placeholder="Escribe el motivo brevemente" style="width: 100%; padding: 12px; border-radius: 10px; border: 1px solid #e2e8f0; outline: none;">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #475569;">Mensaje detallado</label>
                <textarea name="mensaje" rows="5" required placeholder="Describe tu problema con detalle..." style="width: 100%; padding: 12px; border-radius: 10px; border: 1px solid #e2e8f0; outline: none; resize: vertical;"></textarea>
            </div>

            <button type="submit" style="width: 100%; background: var(--primary); color: white; border: none; padding: 14px; border-radius: 12px; font-weight: 700; cursor: pointer; transition: 0.3s;" onmouseover="this.style.opacity='0.9'" onmouseout="this.style.opacity='1'">
                Enviar a Soporte
            </button>
        </form>
    </div>
</main>

<footer style="margin-top: 50px; padding: 40px 0; background: white; border-top: 1px solid #e2e8f0; text-align: center;">
    <p style="color: var(--text-muted); font-size: 14px;">
        &copy; <?= date('Y') ?> TheWebDealer - Todos los derechos reservados.
    </p>
</footer>

<script>
    // Lógica para mostrar/ocultar el campo "Otro"
    document.getElementById('asunto-soporte').addEventListener('change', function() {
        const campoExtra = document.getElementById('campo-especificar');
        if (this.value === 'Otro') {
            campoExtra.style.display = 'block';
            campoExtra.querySelector('input').setAttribute('required', 'true');
        } else {
            campoExtra.style.display = 'none';
            campoExtra.querySelector('input').removeAttribute('required');
        }
    });
</script>

<script src="assets/js/app.js"></script>