<?php include('layouts/header.php'); ?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white text-center">
                    <h4>Descubra seu signo</h4>
                </div>
                <div class="card-body">
                    <!-- Formulário apontando para show_zodiac_sign.php via POST -->
                    <form id="signo-form" method="POST" action="show_zodiac_sign.php">
                        <div class="mb-3">
                            <label for="data_nascimento" class="form-label">Data de nascimento</label>
                            <input type="date" class="form-control" id="data_nascimento" name="data_nascimento" required>
                            <div class="form-text">Ex.: 21/05/1992</div>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Descobrir</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>