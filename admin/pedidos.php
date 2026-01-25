<?php
session_start();
include "../config/db.php";

// SEGURIDAD: Solo admin
if (!isset($_SESSION['user']) || $_SESSION['user']['rol'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

// 1. Traducción de meses a español
$meses = [
    "01" => "Enero", "02" => "Febrero", "03" => "Marzo", 
    "04" => "Abril", "05" => "Mayo", "06" => "Junio",
    "07" => "Julio", "08" => "Agosto", "09" => "Septiembre", 
    "10" => "Octubre", "11" => "Noviembre", "12" => "Diciembre"
];

$mes_num = date('m');
$anio_actual = date('Y');
$mes_espanol = $meses[$mes_num];

// 2. Estadísticas: Ventas totales del mes
$res_stats = $conn->query("SELECT SUM(total) as total FROM pedidos WHERE MONTH(fecha) = $mes_num AND YEAR(fecha) = $anio_actual");
$ventas_mes = $res_stats->fetch_assoc()['total'] ?? 0;

// 3. Obtener pedidos con nombre de cliente, dirección y teléfono
$query = "SELECT p.*, u.nombre as cliente 
          FROM pedidos p 
          JOIN usuarios u ON p.usuario_id = u.id 
          ORDER BY p.fecha DESC";
$res_pedidos = $conn->query($query);

include "../includes/header.php";
?>

<main class="container" style="margin-top: 40px; max-width: 1200px; min-height: 80vh;">
    
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; background: white; padding: 25px; border-radius: 15px; box-shadow: var(--shadow); border: 1px solid #e2e8f0;">
        <div>
            <h2 style="margin: 0; color: #1e293b; display: flex; align-items: center; gap: 10px;">
                <i class="fas fa-truck" style="color: var(--primary);"></i> Gestión de Envíos y Pedidos
            </h2>
            <p style="color: #64748b; margin-top: 5px;">Control de logística y facturación del negocio.</p>
        </div>
        <div style="text-align: right; background: #eff6ff; padding: 15px 25px; border-radius: 12px; border: 1px solid #dbeade;">
            <span style="font-size: 0.75rem; color: #1e40af; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px;">Ventas de <?= $mes_espanol ?></span>
            <h2 style="margin: 0; color: #1e3a8a; font-size: 1.8rem;">U$S <?= number_format($ventas_mes, 2) ?></h2>
        </div>
    </div>

    <div style="background: white; border-radius: 15px; box-shadow: var(--shadow); overflow: hidden; border: 1px solid #e2e8f0;">
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; min-width: 900px;">
                <thead>
                    <tr style="background: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                        <th style="padding: 18px; text-align: left; color: #475569; font-size: 0.85rem; font-weight: 700;">ID</th>
                        <th style="padding: 18px; text-align: left; color: #475569; font-size: 0.85rem; font-weight: 700;">CLIENTE / CONTACTO</th>
                        <th style="padding: 18px; text-align: left; color: #475569; font-size: 0.85rem; font-weight: 700;">DIRECCIÓN DE ENTREGA</th>
                        <th style="padding: 18px; text-align: left; color: #475569; font-size: 0.85rem; font-weight: 700;">TOTAL</th>
                        <th style="padding: 18px; text-align: left; color: #475569; font-size: 0.85rem; font-weight: 700;">ESTADO</th>
                        <th style="padding: 18px; text-align: center; color: #475569; font-size: 0.85rem; font-weight: 700;">TICKET</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $res_pedidos->fetch_assoc()): 
                        $estado = $row['estado'] ?? 'Procesando';
                        
                        // Lógica de colores dinámica
                        $bg = '#fef9c3'; $color = '#854d0e'; // Procesando
                        if($estado == 'Enviado') { $bg = '#e0f2fe'; $color = '#0369a1'; }
                        if($estado == 'Entregado') { $bg = '#dcfce7'; $color = '#166534'; }
                        if($estado == 'Cancelado') { $bg = '#fee2e2'; $color = '#991b1b'; }
                    ?>
                    <tr style="border-bottom: 1px solid #f1f5f9; transition: 0.2s;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='white'">
                        <td style="padding: 18px; font-weight: 600; color: #64748b;">#<?= $row['id'] ?></td>
                        
                        <td style="padding: 18px;">
                            <div style="font-weight: 700; color: #1e293b;"><?= htmlspecialchars($row['cliente']) ?></div>
                            <small style="color: #64748b;"><i class="fas fa-phone"></i> <?= $row['telefono'] ?? 'N/A' ?></small>
                        </td>

                        <td style="padding: 18px; font-size: 0.85rem; color: #1e293b; max-width: 250px;">
                            <div style="display: flex; gap: 8px;">
                                <i class="fas fa-map-marker-alt" style="color: #ef4444; margin-top: 3px;"></i>
                                <span><?= htmlspecialchars($row['direccion'] ?? 'No especificada') ?></span>
                            </div>
                        </td>

                        <td style="padding: 18px; font-weight: 800; color: #1e293b;">U$S <?= number_format($row['total'], 2) ?></td>

                        <td style="padding: 18px;">
                            <form action="actualizar_estado.php" method="POST" style="margin:0; background:none; padding:0; box-shadow:none; border:none;">
                                <input type="hidden" name="pedido_id" value="<?= $row['id'] ?>">
                                <select name="nuevo_estado" onchange="this.form.submit()" 
                                        style="padding: 8px 12px; border-radius: 8px; border: 1px solid transparent; font-size: 0.75rem; font-weight: 700; cursor: pointer; background: <?= $bg ?>; color: <?= $color ?>; outline: none;">
                                    <option value="Procesando" <?= ($estado == 'Procesando') ? 'selected' : '' ?>>Procesando</option>
                                    <option value="Enviado" <?= ($estado == 'Enviado') ? 'selected' : '' ?>>Enviado</option>
                                    <option value="Entregado" <?= ($estado == 'Entregado') ? 'selected' : '' ?>>Entregado</option>
                                    <option value="Cancelado" <?= ($estado == 'Cancelado') ? 'selected' : '' ?>>Cancelado</option>
                                </select>
                            </form>
                        </td>

                        <td style="padding: 18px; text-align: center;">
                            <a href="comprobante.php?id=<?= $row['id'] ?>" target="_blank" 
                               style="display: inline-flex; align-items: center; justify-content: center; width: 35px; height: 35px; border-radius: 8px; background: #f1f5f9; color: #475569; text-decoration: none; transition: 0.3s;" 
                               title="Imprimir Comprobante"
                               onmouseover="this.style.background='var(--primary)'; this.style.color='white'" 
                               onmouseout="this.style.background='#f1f5f9'; this.style.color='#475569'">
                                <i class="fas fa-print"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<footer style="margin-top: 50px; padding: 40px 0; background: white; border-top: 1px solid #e2e8f0; text-align: center;">
    <p style="color: var(--text-muted); font-size: 14px;">
        &copy; <?= date('Y') ?> TheWebDealer - Todos los derechos reservados.
    </p>
</footer>

<script src="../assets/js/app.js"></script>
</body>
</html>