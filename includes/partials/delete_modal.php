<?php
/**
 * Partial: Delete confirmation modal
 * Included once on any page that needs AJAX delete.
 * Controlled by app.js → initDeleteModal()
 */
?>
<div id="delete-modal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="modal-title">
    <div class="modal">
        <h3 class="modal__title" id="modal-title"><?= e(__('confirm_delete')) ?></h3>
        <p class="modal__body"><?= e(__('confirm_delete_msg')) ?></p>
        <div class="modal__actions">
            <button class="btn btn--secondary" data-modal-close type="button">
                <?= e(__('cancel')) ?>
            </button>
            <button id="delete-confirm-btn" class="btn btn--danger" type="button">
                <?= e(__('yes_delete')) ?>
            </button>
        </div>
    </div>
</div>
