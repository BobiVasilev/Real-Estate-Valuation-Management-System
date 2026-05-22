<?php
/**
 * Print All Valuations
 *
 * A clean, printer-friendly page listing all the user's valuations.
 * Opens in a new tab; window.print() fires automatically on load.
 * No navigation or chrome — just the data.
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

requireLogin();

$userId = currentUserId();
$pdo    = getDB();

$stmt = $pdo->prepare('
    SELECT * FROM valuations WHERE user_id = ?
    ORDER BY created_at DESC
');
$stmt->execute([$userId]);
$valuations = $stmt->fetchAll();

$purposeLabels = purposeLabels();
$basisLabels   = valueBasisLabels();
$premiseLabels = valuePremiseLabels();

$lang = currentLang();
?>
<!DOCTYPE html>
<html lang="<?= e($lang) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(__('app_name')) ?> — <?= e(__('print_all')) ?></title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:wght@300;400;500&display=swap');

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', system-ui, sans-serif;
            font-size: 11pt;
            color: #1a1a1a;
            background: white;
            padding: 1.5cm;
        }

        .print-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding-bottom: .75rem;
            border-bottom: 2px solid #1a1a1a;
            margin-bottom: 1.25rem;
        }

        .print-header h1 {
            font-family: 'DM Serif Display', Georgia, serif;
            font-size: 20pt;
            font-weight: 400;
        }

        .print-meta {
            font-size: 9pt;
            color: #555;
            text-align: right;
            line-height: 1.6;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9.5pt;
        }

        thead {
            background: #f5f3ef;
        }

        th {
            padding: .4rem .6rem;
            text-align: left;
            font-size: 7.5pt;
            font-weight: 600;
            letter-spacing: .5px;
            text-transform: uppercase;
            color: #555;
            border-bottom: 1px solid #ccc;
        }

        td {
            padding: .5rem .6rem;
            border-bottom: 1px solid #e5e5e5;
            vertical-align: top;
        }

        tr:last-child td { border-bottom: none; }

        .client-name { font-weight: 500; }
        .client-addr { font-size: 8.5pt; color: #666; margin-top: 2px; }

        .badge {
            display: inline-block;
            padding: 1px 6px;
            background: #f0e8dc;
            color: #6b4f2a;
            border-radius: 99px;
            font-size: 8pt;
            white-space: nowrap;
        }

        .muted { color: #666; font-size: 9pt; }

        .upcoming { color: #8B6F47; font-weight: 600; }

        .print-footer {
            margin-top: 1.5rem;
            padding-top: .5rem;
            border-top: 1px solid #ccc;
            font-size: 8.5pt;
            color: #777;
            display: flex;
            justify-content: space-between;
        }

        .no-data {
            padding: 2rem;
            text-align: center;
            color: #777;
        }

        @media print {
            body { padding: 1cm; }
            @page { margin: 1.5cm; }
        }
    </style>
</head>
<body>

    <!-- Header -->
    <div class="print-header">
        <div>
            <h1><?= e(__('app_name')) ?></h1>
            <p style="color:#555; font-size:10pt; margin-top:.2rem;"><?= e(__('print_all')) ?></p>
        </div>
        <div class="print-meta">
            <div><?= e(__('print_prepared_by')) ?>: <strong><?= e(currentUserName()) ?></strong></div>
            <div><?= e(__('print_date')) ?>: <?= date('d. m. Y, H:i') ?></div>
            <div><?= e(__('dashboard_total')) ?>: <?= count($valuations) ?></div>
        </div>
    </div>

    <?php if (empty($valuations)): ?>
        <p class="no-data"><?= e(__('dashboard_empty')) ?></p>
    <?php else: ?>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th><?= e(__('client_name')) ?></th>
                <th><?= e(__('purpose')) ?></th>
                <th><?= e(__('value_basis')) ?></th>
                <th><?= e(__('value_premise')) ?></th>
                <th><?= e(__('first_viewing')) ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($valuations as $i => $v):
                $dtViewing = DateTime::createFromFormat('Y-m-d H:i:s', $v['first_viewing']);
                $isUpcoming = $dtViewing && $dtViewing > new DateTime();
            ?>
            <tr>
                <td class="muted"><?= $i + 1 ?></td>
                <td>
                    <div class="client-name"><?= e($v['client_name']) ?></div>
                    <div class="client-addr"><?= e($v['client_address']) ?></div>
                </td>
                <td><span class="badge"><?= resolveLabel($v['purpose'], $purposeLabels) ?></span></td>
                <td class="muted"><?= resolveLabel($v['value_basis'], $basisLabels) ?></td>
                <td class="muted"><?= resolveLabel($v['value_premise'], $premiseLabels) ?></td>
                <td class="<?= $isUpcoming ? 'upcoming' : 'muted' ?>">
                    <?= $dtViewing ? e($dtViewing->format('d. m. Y')) : '—' ?>
                    <?php if ($dtViewing): ?>
                    <br><span style="font-size:8.5pt; font-weight:400;"><?= e($dtViewing->format('H:i')) ?></span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>

    <div class="print-footer">
        <span><?= e(__('app_name')) ?> — <?= e(__('app_tagline')) ?></span>
        <span><?= date('Y') ?></span>
    </div>

    <script>window.addEventListener('load', () => window.print());</script>
</body>
</html>
