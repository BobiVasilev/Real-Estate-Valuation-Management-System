<?php
/**
 * Partial: Valuation form fields
 *
 * Requires the following variables to be set before including:
 *   $v        array  — current field values (empty strings for add, row data for edit)
 *   $errors   array  — field-level validation errors keyed by field name
 *
 * The <form> tag and submit button are provided by the parent page.
 */

$purposeOptions = purposeLabels();
$basisOptions   = valueBasisLabels();
$premiseOptions = valuePremiseLabels();

/**
 * Render a <select> element with correct selected state.
 */
function renderSelect(string $name, string $id, array $options, string $selected, array $errors, string $placeholder): void
{
    $invalid = isset($errors[$name]) ? ' is-invalid' : '';
    echo '<select name="' . e($name) . '" id="' . e($id) . '" class="form-select' . $invalid . '" required>';
    echo '<option value="" disabled' . ($selected === '' ? ' selected' : '') . '>' . e($placeholder) . '</option>';
    foreach ($options as $value => $label) {
        $sel = ($selected === $value) ? ' selected' : '';
        echo '<option value="' . e($value) . '"' . $sel . '>' . e($label) . '</option>';
    }
    echo '</select>';
}
?>

<!-- Row 1: client name + address -->
<div class="form-group">
    <label class="form-label" for="client_name">
        <?= e(__('client_name')) ?><span class="required" aria-hidden="true">*</span>
    </label>
    <input
        type="text"
        id="client_name"
        name="client_name"
        class="form-input <?= isset($errors['client_name']) ? 'is-invalid' : '' ?>"
        value="<?= e($v['client_name'] ?? '') ?>"
        required
        autocomplete="off"
        placeholder="npr. Janez Novak d.o.o."
        data-error-required="<?= e(__('field_required')) ?>"
    >
    <?php if (isset($errors['client_name'])): ?>
        <div class="form-error"><?= e($errors['client_name']) ?></div>
    <?php endif; ?>
</div>

<div class="form-group">
    <label class="form-label" for="client_address">
        <?= e(__('client_address')) ?><span class="required" aria-hidden="true">*</span>
    </label>
    <input
        type="text"
        id="client_address"
        name="client_address"
        class="form-input <?= isset($errors['client_address']) ? 'is-invalid' : '' ?>"
        value="<?= e($v['client_address'] ?? '') ?>"
        required
        autocomplete="off"
        placeholder="npr. Slovenska cesta 1, 1000 Ljubljana"
        data-error-required="<?= e(__('field_required')) ?>"
    >
    <?php if (isset($errors['client_address'])): ?>
        <div class="form-error"><?= e($errors['client_address']) ?></div>
    <?php endif; ?>
</div>

<!-- Row 2: purpose -->
<div class="form-group">
    <label class="form-label" for="purpose">
        <?= e(__('purpose')) ?><span class="required" aria-hidden="true">*</span>
    </label>
    <?php renderSelect('purpose', 'purpose', $purposeOptions, $v['purpose'] ?? '', $errors, '— ' . __('purpose') . ' —') ?>
    <?php if (isset($errors['purpose'])): ?>
        <div class="form-error"><?= e($errors['purpose']) ?></div>
    <?php endif; ?>
</div>

<!-- Row 3: value basis + value premise side by side -->
<div class="form-row">
    <div class="form-group">
        <label class="form-label" for="value_basis">
            <?= e(__('value_basis')) ?><span class="required" aria-hidden="true">*</span>
        </label>
        <?php renderSelect('value_basis', 'value_basis', $basisOptions, $v['value_basis'] ?? '', $errors, '— ' . __('value_basis') . ' —') ?>
        <?php if (isset($errors['value_basis'])): ?>
            <div class="form-error"><?= e($errors['value_basis']) ?></div>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label class="form-label" for="value_premise">
            <?= e(__('value_premise')) ?><span class="required" aria-hidden="true">*</span>
        </label>
        <?php renderSelect('value_premise', 'value_premise', $premiseOptions, $v['value_premise'] ?? '', $errors, '— ' . __('value_premise') . ' —') ?>
        <?php if (isset($errors['value_premise'])): ?>
            <div class="form-error"><?= e($errors['value_premise']) ?></div>
        <?php endif; ?>
    </div>
</div>

<!-- Row 4: first viewing — custom DD.MM.YYYY HH:MM picker -->
<?php
// Convert stored Y-m-d H:i:s or Y-m-dTH:i to display format dd.mm.yyyy hh:mm
$viewingDisplay = '';
$raw = $v['first_viewing'] ?? '';
if ($raw !== '') {
    $dtParse = DateTime::createFromFormat('Y-m-d\TH:i', $raw)
             ?: DateTime::createFromFormat('Y-m-d H:i:s', $raw)
             ?: DateTime::createFromFormat('Y-m-d H:i', $raw);
    if ($dtParse) $viewingDisplay = $dtParse->format('d.m.Y H:i');
}
$maxYear = date('Y');
?>
<div class="form-group">
    <label class="form-label" for="first_viewing_display">
        <?= e(__('first_viewing')) ?><span class="required" aria-hidden="true">*</span>
    </label>

    <!-- Visible display input -->
    <input
        type="text"
        id="first_viewing_display"
        class="form-input <?= isset($errors['first_viewing']) ? 'is-invalid' : '' ?>"
        value="<?= e($viewingDisplay) ?>"
        placeholder="DD.MM.LLLL HH:MM"
        autocomplete="off"
        inputmode="numeric"
        maxlength="16"
        data-viewing-display
    >

    <!-- Hidden field submitted to server (Y-m-dTH:i format) -->
    <input type="hidden" id="first_viewing" name="first_viewing"
           value="<?= e($v['first_viewing'] ?? '') ?>"
           data-viewing-hidden
           data-max-year="<?= $maxYear ?>">

    <div class="form-hint"><?= e(__('viewing_date_hint')) ?></div>
    <?php if (isset($errors['first_viewing'])): ?>
        <div class="form-error"><?= e($errors['first_viewing']) ?></div>
    <?php endif; ?>
</div>

<script>
(function () {
    const display = document.querySelector('[data-viewing-display]');
    const hidden  = document.querySelector('[data-viewing-hidden]');
    if (!display || !hidden) return;

    const maxYear = parseInt(hidden.dataset.maxYear, 10);

    // Auto-insert dots and colon as user types
    display.addEventListener('input', function () {
        let val = this.value.replace(/[^0-9]/g, '');
        let out = '';
        if (val.length > 0)  out = val.substring(0, 2);
        if (val.length > 2)  out += '.' + val.substring(2, 4);
        if (val.length > 4)  out += '.' + val.substring(4, 8);
        if (val.length > 8)  out += ' ' + val.substring(8, 10);
        if (val.length > 10) out += ':' + val.substring(10, 12);
        this.value = out;
        syncHidden();
    });

    display.addEventListener('keydown', function (e) {
        // Allow backspace to work naturally
        if (e.key === 'Backspace') {
            // Remove trailing separator if present
            const v = this.value;
            if (v.endsWith('.') || v.endsWith(' ') || v.endsWith(':')) {
                e.preventDefault();
                this.value = v.slice(0, -1);
                syncHidden();
            }
        }
    });

    function syncHidden() {
        const val = display.value; // e.g. "14.06.2025 10:30"
        const match = val.match(/^(\d{2})\.(\d{2})\.(\d{4})\s(\d{2}):(\d{2})$/);
        if (match) {
            const [, dd, mm, yyyy, hh, mi] = match;
            const year = parseInt(yyyy, 10);
            if (year > maxYear) {
                display.classList.add('is-invalid');
                hidden.value = '';
                return;
            }
            display.classList.remove('is-invalid');
            hidden.value = `${yyyy}-${mm}-${dd}T${hh}:${mi}`;
        } else {
            hidden.value = '';
        }
    }

    // Validate on blur
    display.addEventListener('blur', function () {
        const val = this.value.trim();
        if (val === '') { hidden.value = ''; return; }
        const match = val.match(/^(\d{2})\.(\d{2})\.(\d{4})\s(\d{2}):(\d{2})$/);
        if (!match) {
            display.classList.add('is-invalid');
        } else {
            const year = parseInt(match[3], 10);
            if (year > maxYear) {
                display.classList.add('is-invalid');
                hidden.value = '';
            } else {
                display.classList.remove('is-invalid');
            }
        }
    });
})();
</script>
