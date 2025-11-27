<?php
echo '
<div class="container container-narrow py-5" style="max-width: 550px;">
    <div class="card-custom">
        <h3 class="mb-3">Přihlášení</h3>

        <form method="post">
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input class="form-control" type="email" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Heslo</label>
                <input class="form-control" type="password" required>
            </div>

            <button class="btn btn-primary w-100">Přihlásit</button>
        </form>
    </div>
</div>
';
?>
