<?php require_once APPROOT . '/views/includes/header.php'; ?>
<div class="container">
    <div class="row mt-4 justify-content-center"><div class="col-8"><h3><?= htmlspecialchars($data['title'], ENT_QUOTES, 'UTF-8'); ?></h3></div></div>
    <?php if (!empty($data['errors'])): ?><div class="row justify-content-center"><div class="col-8"><div class="alert alert-danger"><ul class="mb-0"><?php foreach ($data['errors'] as $error): ?><li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li><?php endforeach; ?></ul></div></div></div><?php endif; ?>
    <div class="row mt-3 justify-content-center"><div class="col-8">
        <form action="<?= URLROOT; ?>/SneakersController/update/<?= (int)$data['sneaker']->Id; ?>" method="post">
            <?php foreach (['merk' => 'Merk', 'model' => 'Model', 'type' => 'Type', 'materiaal' => 'Materiaal', 'prijs' => 'Prijs', 'releasedatum' => 'Releasedatum', 'gewicht' => 'Gewicht (gram)'] as $field => $label):
                $property = $field === 'materiaal' ? 'Materiaal' : ucfirst($field);
                $value = $_POST[$field] ?? $data['sneaker']->$property;
                $numeric = in_array($field, ['prijs', 'gewicht'], true);
            ?>
            <div class="mb-3"><label for="<?= $field; ?>" class="form-label"><?= $label; ?></label>
                <input name="<?= $field; ?>" id="<?= $field; ?>" type="<?= $field === 'releasedatum' ? 'date' : ($numeric ? 'number' : 'text'); ?>" class="form-control <?= isset($data['errors'][$field]) ? 'is-invalid' : ''; ?>" value="<?= htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); ?>" <?= $field === 'prijs' ? 'min="0" max="9999.99" step="0.01"' : ''; ?> <?= $field === 'gewicht' ? 'min="0" max="500" step="1"' : ''; ?> required>
                <?php if (isset($data['errors'][$field])): ?><div class="invalid-feedback"><?= htmlspecialchars($data['errors'][$field], ENT_QUOTES, 'UTF-8'); ?></div><?php endif; ?>
            </div><?php endforeach; ?>
            <button type="submit" class="btn btn-primary">Opslaan</button> <a href="<?= URLROOT; ?>/SneakersController/index" class="btn btn-outline-secondary">Terug</a>
        </form>
    </div></div>
</div>
<?php require APPROOT . '/views/includes/footer.php'; ?>
