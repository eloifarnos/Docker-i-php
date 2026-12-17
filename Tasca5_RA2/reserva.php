<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <title>Reserves extraescolars</title>
    <link rel="stylesheet" href="estil.css">
</head>
<?php
require_once 'activitats.php';   // Carrega l'array $activitats

// Constants de la reserva
define('MIN_PARTICIPANTS', 1);
define('MAX_PARTICIPANTS', 5);
define('MIN_GRUP', 4);             // a partir d'aquest nombre hi ha descompte de grup
define('DESCOMPTE_ESTUDIANT', 20); // percentatge
define('DESCOMPTE_GRUP', 10);      // percentatge

// Funció per formatar imports en euros
function euros(float $import): string {
    return number_format($import, 2, ',', '.') . ' €';
}

$errors  = [];
$reserva = null;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $errors[] = "Cal omplir el formulari des de la pàgina d'activitats.";
} else {
    // 1. Recollida de dades
    $nom          = trim($_POST['nom'] ?? '');
    $codi         = $_POST['activitat'] ?? '';
    $participants = filter_var(
        $_POST['participants'] ?? '',
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => MIN_PARTICIPANTS, 'max_range' => MAX_PARTICIPANTS]]
    );
    $estudiant    = $_POST['estudiant'] ?? '';
    $condicions   = isset($_POST['condicions']);

    // 2. Validació amb PHP
    if ($nom === '') {
        $errors[] = "El nom de la persona responsable no pot estar buit.";
    }
    if (!isset($activitats[$codi])) {
        $errors[] = "L'activitat seleccionada no existeix.";
    }
    if ($participants === false) {
        $errors[] = "El nombre de participants ha de ser un enter entre 1 i 5.";
    }
    if (!in_array($estudiant, ['si', 'no'], true)) {
        $errors[] = "La resposta sobre si és estudiant no és vàlida.";
    }
    if (!$condicions) {
        $errors[] = "Cal acceptar les condicions.";
    }

    // 3. Disponibilitat (només si les dades són correctes)
    if (empty($errors)) {
        $activitat = $activitats[$codi];

        if ($activitat['places'] === 0) {
            $errors[] = "Aquesta activitat està completa.";
        } elseif ($participants > $activitat['places']) {
            $errors[] = "No hi ha prou places per a aquesta reserva.";
        }
    }

    // 4. Càlcul del preu (només si no hi ha errors)
    if (empty($errors)) {
        $importInicial = $activitat['preu'] * $participants;

        if ($estudiant === 'si') {
            $percentatge = DESCOMPTE_ESTUDIANT;
        } elseif ($participants >= MIN_GRUP) {
            $percentatge = DESCOMPTE_GRUP;
        } else {
            $percentatge = 0;
        }

        $importDescompte = $importInicial * $percentatge / 100;
        $totalFinal      = $importInicial - $importDescompte;

        $reserva = [
            'nom'           => $nom,
            'activitat'     => $activitat['nom'],
            'participants'  => $participants,
            'preu'          => $activitat['preu'],
            'importInicial' => $importInicial,
            'percentatge'   => $percentatge,
            'descompte'     => $importDescompte,
            'total'         => $totalFinal,
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <title>Resultat de la reserva</title>
</head>
<body>
<?php if (!empty($errors)): ?>

    <!-- Llista d'errors -->
    <h1>No s'ha pogut fer la reserva</h1>
    <ul>
        <?php foreach ($errors as $error): ?>
            <li><?= htmlspecialchars($error) ?></li>
        <?php endforeach; ?>
    </ul>
    <p><a href="activitats.php">Tornar al formulari</a></p>

<?php else: ?>

    <!-- Resum de la reserva -->
    <h1>Resum de la reserva</h1>
    <ul>
        <li><strong>Persona responsable:</strong> <?= htmlspecialchars($reserva['nom']) ?></li>
        <li><strong>Activitat:</strong> <?= htmlspecialchars($reserva['activitat']) ?></li>
        <li><strong>Nombre de participants:</strong> <?= $reserva['participants'] ?></li>
        <li><strong>Preu per persona:</strong> <?= euros($reserva['preu']) ?></li>
        <li><strong>Import inicial:</strong> <?= euros($reserva['importInicial']) ?></li>
        <li><strong>Descompte:</strong> <?= $reserva['percentatge'] ?> % (<?= euros($reserva['descompte']) ?>)</li>
        <li><strong>Total final:</strong> <?= euros($reserva['total']) ?></li>
    </ul>

    <p><strong>Reserva possible</strong></p>
    <p><a href="activitats.php">Tornar a la pàgina d'activitats</a></p>

<?php endif; ?>
</body>
</html>