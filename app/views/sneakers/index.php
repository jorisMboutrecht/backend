<?php require_once APPROOT . '/views/includes/header.php'; ?>


<!-- voor het centreren van de container gebruiken we het boodstrap grid -->
<div class="container">
    <div class="row mt-4 d-flex justify-container-center">
        <div class="col-10">
            <h3><?php echo $data['title']; ?></h3>
        </div>
    </div>

    <div class="row mt-3 d-<?= $data['display']; ?> justify-container-center">
        <div class="col-10 text-begin text-primary">
            <div class="alert alert-succes" role="alert">
                <?= $data['message']; ?>
            </div>
        </div>
    </div>

    <div class="row mt-3 d-flex justify-content-center">
        <div class="col-10 text-begin text-danger">
            <a href="<?= URLROOT; ?>/SneakersController/create" 
            class="btn btn-warning"
            role="button">Nieuwe smartphone
        </a>
        </div>
    </div>


    <div class="row mt-3 d-flex justify-container-center">
        
        <div class="col-10">
            
            <div class="col-10">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Merk</th>
                            <th>Model</th>
                            <th>Type</th>
                            <th>Prijs</th>
                            <th>Matriaal</th>
                            <th>Realsedatum</th>
                            <th>Gewicht</th>
                            <th>Wijzig</th>
                            <th>Verwijder</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($data['result'] as $sneakers) : ?>
                            <tr>
                                <td><?= $sneakers->Merk; ?></td>
                                <td><?= $sneakers->Model; ?></td>
                                <td><?= $sneakers->Type; ?></td>
                                <td><?= $sneakers->Prijs; ?></td>
                                <td><?= $sneakers->Materiaal; ?></td>
                                <td><?= $sneakers->Releasedatum; ?></td>
                                <td><?= $sneakers->Gewicht; ?></td>
                                <td class="text-center">
                                    <a href="<?= URLROOT; ?>/SneakersController/update/<?= $sneakers->Id; ?>">
                                        <i class="bi bi-pencil-fill text-succes"></i>
                                    </a>
                                </td>
                                <td class="text-center">
                                    <a href="<?= URLROOT; ?>/SneakersController/delete/<?= $sneakers->Id; ?>"
                                        onclick="return confirm('weet je zeker dat je dit record wilt verwijderen?');">
                                        <i class="bi bi-trash3-fill text-danger"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <a href="<?= URLROOT; ?>/homepages/index" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Terug naar homepagina
                </a>
            </div>
        </div>

    </div>
</div>

<?php require_once APPROOT .  '/views/includes/footer.php'; ?>