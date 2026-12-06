<?php

/** @var string|null $message */
/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Support\View $view */

$view->setLayout('auth');
?>

<div class="container">
    <div class="row">
        <div class="col-sm-9 col-md-7 col-lg-5 mx-auto">
            <div class="card card-signin my-5">
                <div class="card-body">
                    <h1 class="card-title text-center">Prihlásenie</h1>
                    <div class="text-center text-danger mb-3">
                        <?= $message === null ? '' : htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
                    </div>
                    <form class="form-signin" method="post" action="<?= $link->url('auth.login') ?>">
                        <div class="form-label-group mb-3">
                            <label for="username" class="form-label">Používateľské meno</label>
                            <input name="username" type="text" id="username" class="form-control" autocomplete="username" required autofocus>
                        </div>

                        <div class="form-label-group mb-3">
                            <label for="password" class="form-label">Heslo</label>
                            <input name="password" type="password" id="password" class="form-control"
                                   autocomplete="current-password" required>
                        </div>
                        <div class="text-center">
                            <button class="btn btn-primary" type="submit">Prihlásiť sa</button>
                        </div>
                    </form>
                    <p class="text-center mt-3">Ešte nemáte účet? <a href="<?= $link->url('auth.register') ?>">Zaregistrujte sa</a>.</p>
                </div>
            </div>
        </div>
    </div>
</div>
