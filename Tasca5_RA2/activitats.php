<?php
// Array multidimensional amb les activitats (preu per persona)
$activitats = [
    'A01' => ['nom' => 'Robòtica',        'preu' => 20, 'places' => 8],
    'A02' => ['nom' => 'Fotografia',      'preu' => 15, 'places' => 0],
    'A03' => ['nom' => 'Disseny web',     'preu' => 25, 'places' => 5],
    'A04' => ['nom' => 'Edició de vídeo', 'preu' => 18, 'places' => 3],
];

// Si aquest fitxer s'ha carregat des de reserva.php (require_once),
// només ens interessa l'array: sortim sense mostrar la pàgina.
if (get_included_files()[0] !== __FILE__) {
    return;
}
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <title>Activitats extraescolars</title>
    <link rel="stylesheet" href="estil.css">
</head>
<body>
    <h1>Activitats extraescolars</h1>

    <!-- Catàleg d'activitats -->
    <table border="1">
        <tr>
            <th>Activitat</th>
            <th>Preu per persona</th>
            <th>Places disponibles</th>
            <th>Estat</th>
        </tr>
        <?php foreach ($activitats as $activitat): ?>
            <tr>
                <td><?= htmlspecialchars($activitat['nom']) ?></td>
                <td><?= $activitat['preu'] ?> €</td>
                <td><?= $activitat['places'] ?></td>
                <td>
                    <?php if ($activitat['places'] > 0): ?>
                        Disponible
                    <?php else: ?>
                        Completa
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <p>Nombre total d'activitats: <?= count($activitats) ?></p>

    <!-- Formulari de reserva -->
    <h2>Fes la teva reserva</h2>
    <form action="reserva.php" method="post">
        <p>
            <label for="nom">Nom de la persona responsable:</label>
            <input type="text" id="nom" name="nom" required>
        </p>

        <p>
            <label for="activitat">Activitat:</label>
            <select id="activitat" name="activitat" required>
                <option value="">-- Selecciona una activitat --</option>
                <?php foreach ($activitats as $codi => $activitat): ?>
                    <option value="<?= $codi ?>">
                        <?= htmlspecialchars($activitat['nom']) ?>
                        (<?= $activitat['preu'] ?> € per persona)
                        <?= $activitat['places'] === 0 ? '- COMPLETA' : '' ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>

        <p>
            <label for="participants">Nombre de participants (1-5):</label>
            <input type="number" id="participants" name="participants" min="1" max="5" required>
        </p>

        <p>
            <label for="estudiant">És estudiant del centre?</label>
            <select id="estudiant" name="estudiant" required>
                <option value="">-- Selecciona --</option>
                <option value="si">Sí</option>
                <option value="no">No</option>
            </select>
        </p>

        <p>
            <input type="checkbox" id="condicions" name="condicions" value="1" required>
            <label for="condicions">Accepto les condicions de la reserva</label>
        </p>

        <p>
            <button type="submit">Enviar reserva</button>
        </p>
    </form>
</body>
</html>