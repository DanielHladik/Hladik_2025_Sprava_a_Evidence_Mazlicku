<?php
echo '
<div class="container container-narrow py-5" style="max-width: 550px;">
    <div class="card-custom">

        <h3 class="mb-3">Registrace</h3>

        <form method="post">

            <div class="mb-3">
                <label class="form-label">Jméno</label>
                <input class="form-control" type="text" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input class="form-control" type="email" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Heslo</label>
                <input class="form-control" type="password" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Potvrzení hesla</label>
                <input class="form-control" type="password" required>
            </div>

            <button class="btn btn-success w-100">Registrovat</button>

        </form>

    </div>
</div>
';
?>

