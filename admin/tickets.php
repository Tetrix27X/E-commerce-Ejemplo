<?php
include "../config/db.php";

// 1. LÓGICA DE CONTROL (Antes de cualquier salida HTML)
// Esto evita el error de "headers already sent"
if (isset($_GET['resolver'])) {
    $id_ticket = intval($_GET['resolver']);
    $upd = $conn->prepare("UPDATE tickets_soporte SET estado = 'resuelto' WHERE id = ?");
    $upd->bind_param("i", $id_ticket);
    $upd->execute();
    
    // Ahora la redirección funciona porque no hay HTML enviado aún
    header("Location: tickets.php");
    exit;
}

// 2. INCLUIR HEADER (Empieza la salida de texto al navegador)
include "../includes/header.php";

// Verificar si es admin (Seguridad)
if (!isset($_SESSION['user']) || $_SESSION['user']['rol'] !== 'admin') {
    echo "<script>window.location.href='../index.php';</script>";
    exit;
}

// 3. CONSULTA DE DATOS
$query = "SELECT t.*, u.nombre as cliente_nombre, u.email as cliente_email, u.telefono as cliente_tel 
          FROM tickets_soporte t 
          LEFT JOIN usuarios u ON t.usuario_id = u.id 
          ORDER BY t.fecha_creacion DESC";
$res = $conn->query($query);
?>

<main class="container" style="margin-top: 40px; min-height: 80vh;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h1 style="font-weight: 800;">Gestión de Soporte</h1>
        <span style="background: #e2e8f0; padding: 5px 15px; border-radius: 20px; font-size: 0.9rem; font-weight: 600;">
            <?= $res->num_rows ?> Tickets totales
        </span>
    </div>

    <div style="background: white; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); overflow: hidden; border: 1px solid #f1f5f9;">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead style="background: #f8fafc; border-bottom: 1px solid #f1f5f9;">
                <tr>
                    <th style="padding: 15px;">Fecha</th>
                    <th style="padding: 15px;">Cliente</th>
                    <th style="padding: 15px;">Asunto</th>
                    <th style="padding: 15px;">Mensaje</th>
                    <th style="padding: 15px;">Estado</th>
                    <th style="padding: 15px;">Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php while($t = $res->fetch_assoc()): ?>
                    <tr style="border-bottom: 1px solid #f1f5f9; transition: 0.3s;" onmouseover="this.style.background='#fcfcfc'" onmouseout="this.style.background='transparent'">
                        <td style="padding: 15px; font-size: 0.85rem; color: #64748b;">
                            <?= date('d/m/H:i', strtotime($t['fecha_creacion'])) ?>
                        </td>
                        
                        <td style="padding: 15px;">
                            <div style="font-weight: 700; color: #1e293b;"><?= htmlspecialchars($t['cliente_nombre'] ?? 'Invitado') ?></div>
                            <div style="font-size: 0.8rem; color: #94a3b8;"><?= htmlspecialchars($t['cliente_email'] ?? '-') ?></div>
                            <?php if(!empty($t['cliente_tel'])): ?>
                                <div style="font-size: 0.75rem; color: var(--primary); font-weight: 600; margin-top: 4px; display: flex; align-items: center; gap: 5px;">
                                    <i class="fas fa-phone-alt" style="font-size: 0.7rem;"></i> 
                                    <a href="tel:<?= $t['cliente_tel'] ?>" style="color: inherit; text-decoration: none;"><?= htmlspecialchars($t['cliente_tel']) ?></a>
                                </div>
                            <?php endif; ?>
                        </td>

                        <td style="padding: 15px; font-weight: 600; color: var(--primary);">
                            <?= htmlspecialchars($t['asunto']) ?>
                        </td>
                        <td style="padding: 15px; font-size: 0.9rem; max-width: 300px; color: #475569;">
                            <?= nl2br(htmlspecialchars($t['mensaje'])) ?>
                        </td>
                        <td style="padding: 15px;">
                            <?php if($t['estado'] === 'abierto'): ?>
                                <span style="background: #fef9c3; color: #854d0e; padding: 4px 10px; border-radius: 8px; font-size: 0.75rem; font-weight: 800; text-transform: uppercase;">Abierto</span>
                            <?php else: ?>
                                <span style="background: #dcfce7; color: #166534; padding: 4px 10px; border-radius: 8px; font-size: 0.75rem; font-weight: 800; text-transform: uppercase;">Resuelto</span>
                            <?php endif; ?>
                        </td>
                        <td style="padding: 15px;">
                            <?php if($t['estado'] === 'abierto'): ?>
                                <a href="tickets.php?resolver=<?= $t['id'] ?>" 
                                   style="color: #22c55e; text-decoration: none; font-size: 1.2rem;" 
                                   title="Marcar como resuelto"
                                   onclick="return confirm('¿Marcar este ticket como resuelto?')">
                                    <i class="fas fa-check-circle"></i>
                                </a>
                            <?php else: ?>
                                <i class="fas fa-check-double" style="color: #94a3b8;" title="Ya resuelto"></i>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</main>

<footer style="margin-top: 50px; padding: 40px 0; background: white; border-top: 1px solid #e2e8f0; text-align: center;">
    <p style="color: #94a3b8; font-size: 14px;">
        &copy; <?= date('Y') ?> TheWebDealer - Todos los derechos reservados.
    </p>
</footer>

<script src="../assets/js/app.js"></script>
</body>
</html>