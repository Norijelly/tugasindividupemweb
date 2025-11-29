<?= $this->include('layout/v_head'); ?>
<?= $this->include('layout/v_navbar'); ?>
<?= $this->include('layout/v_sidebar'); ?>

<div class="content-wrapper">
    <?= $this->renderSection('content'); ?> 
</div>

<?= $this->include('layout/v_footer'); ?>
