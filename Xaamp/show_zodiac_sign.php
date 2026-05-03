<?php include('layouts/header.php'); ?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6 text-center">
            <?php
            // Recebe a data do formulário
            $data_nascimento = $_POST['data_nascimento']; 
            
            if (!empty($data_nascimento)) {
                // Carrega o arquivo XML
                $signos = simplexml_load_file("signos.xml");
                
                // Formata a data do usuário para pegar apenas Mês e Dia (ex: '05-21')
                $data_user = new DateTime($data_nascimento);
                $mes_dia_user = $data_user->format('m-d');
                
                $signo_encontrado = null;

                // Itera sobre cada signo no XML
                foreach ($signos->signo as $signo) {
                    // Transforma as datas do XML de "d/m" para objetos DateTime usando um ano fixo (2000)
                    $dataInicio = DateTime::createFromFormat('d/m/Y', $signo->dataInicio . '/2000');
                    $dataFim = DateTime::createFromFormat('d/m/Y', $signo->dataFim . '/2000');
                    // Data do usuário também com ano fixo para poder comparar corretamente
                    $dataAnalise = DateTime::createFromFormat('m-d-Y', $mes_dia_user . '-2000');

                    // Lógica para tratar Capricórnio (que começa em dezembro de um ano e termina em janeiro do outro)
                    if ($dataInicio > $dataFim) {
                        if ($dataAnalise->format('m') == '01') {
                            $dataInicio->modify('-1 year');
                        } else {
                            $dataFim->modify('+1 year');
                        }
                    }

                    // Verifica se a data de nascimento está dentro do range
                    if ($dataAnalise >= $dataInicio && $dataAnalise <= $dataFim) {
                        $signo_encontrado = $signo;
                        break; // Para o loop pois já achou
                    }
                }

                if ($signo_encontrado) {
                    echo "<div class='card shadow signo-card'>";
                    echo "<div class='card-body'>";
                    echo "<h1 class='display-4 text-primary'>{$signo_encontrado->signoNome}</h1>";
                    echo "<p class='lead mt-4'>{$signo_encontrado->descricao}</p>";
                    echo "</div>";
                    echo "</div>";
                } else {
                    echo "<div class='alert alert-danger'>Não foi possível identificar o signo. Verifique a data inserida.</div>";
                }
            } else {
                echo "<div class='alert alert-warning'>Nenhuma data foi informada.</div>";
            }
            ?>
            <div class="mt-4">
                <a href="index.php" class="btn btn-secondary">Voltar</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>