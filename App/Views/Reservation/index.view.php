<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Reservation[] $reservations */
/** @var array<int, \App\Models\ReservationService[]> $servicesByReservation */
$escape = static fn(string $value): string => htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
?>
<section class="reservation-page content-width">
    <div class="reservation-heading">
        <div>
            <p class="eyebrow">Villa Lúka · evidencia</p>
            <h1>Rezervácie</h1>
            <p>Prehľad predbežných rezervácií svadieb a podujatí.</p>
        </div>
        <a class="button" href="<?= $link->url('reservation.create') ?>">Pridať rezerváciu</a>
    </div>

    <?php if ($reservations === []): ?>
        <p class="reservation-empty">Zatiaľ nie sú evidované žiadne rezervácie.</p>
    <?php else: ?>
        <div class="reservation-tools">
            <label for="reservation-search">Hľadať rezerváciu</label>
            <input id="reservation-search" type="search" placeholder="Meno, e-mail, termín alebo balík">
            <p id="reservation-count" aria-live="polite"></p>
            <p id="reservation-no-results" hidden>Nenašli sa rezervácie zodpovedajúce vyhľadávaniu.</p>
        </div>
        <div class="reservation-table-wrap">
            <table class="reservation-table" data-reservation-table>
                <thead>
                <tr>
                    <th><button type="button" data-sort="0" data-sort-type="text">Meno</button></th>
                    <th><button type="button" data-sort="1" data-sort-type="text">E-mail</button></th>
                    <th><button type="button" data-sort="2" data-sort-type="date">Termín</button></th>
                    <th><button type="button" data-sort="3" data-sort-type="number">Hostia</button></th>
                    <th><button type="button" data-sort="4" data-sort-type="text">Balík</button></th>
                    <th>Doplnkové služby</th>
                    <th>Akcie</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($reservations as $reservation): ?>
                    <tr data-reservation-row>
                        <td><?= $escape($reservation->customer_name) ?></td>
                        <td><?= $escape($reservation->email) ?></td>
                        <td><?= $escape($reservation->event_date) ?></td>
                        <td><?= $reservation->guest_count ?></td>
                        <td><?= $escape($reservation->package_name) ?></td>
                        <td>
                            <?php if (($servicesByReservation[$reservation->id] ?? []) === []): ?>
                                Žiadne
                            <?php endif; ?>
                            <?php foreach ($servicesByReservation[$reservation->id] ?? [] as $service): ?>
                                <a class="reservation-edit" href="<?= $link->url('manager.edit', ['entity' => 'services', 'id' => $service->id]) ?>">
                                    <?= $escape($service->name) ?> · <?= number_format($service->price, 2, ',', ' ') ?> €
                                </a><br>
                            <?php endforeach; ?>
                        </td>
                        <td class="reservation-actions">
                            <a class="reservation-edit" href="<?= $link->url('reservation.edit', ['id' => $reservation->id]) ?>">Upraviť</a>
                            <form method="post" action="<?= $link->url('reservation.delete') ?>"
                                  onsubmit="return confirm('Naozaj chcete vymazať túto rezerváciu?');">
                                <input type="hidden" name="id" value="<?= $reservation->id ?>">
                                <button class="reservation-delete" type="submit">Vymazať</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
