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

<!-- Row 4: first viewing datetime -->
<div class="form-group">
    <label class="form-label" for="first_viewing">
        <?= e(__('first_viewing')) ?><span class="required" aria-hidden="true">*</span>
    </label>
    <input
        type="datetime-local"
        id="first_viewing"
        name="first_viewing"
        class="form-input <?= isset($errors['first_viewing']) ? 'is-invalid' : '' ?>"
        value="<?= e($v['first_viewing'] ?? '') ?>"
        required
        data-error-required="<?= e(__('field_required')) ?>"
    >
    <div class="form-hint"><?= e(__('first_viewing')) ?> — DD.MM.YYYY HH:MM</div>
    <?php if (isset($errors['first_viewing'])): ?>
        <div class="form-error"><?= e($errors['first_viewing']) ?></div>
    <?php endif; ?>
</div>
