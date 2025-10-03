<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Respostas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<style>
    body {
        background-color: #fff;
    }
        
    main{
        display: flex;
        justify-content: center;
        margin-top: 200px
    }

</style>
<body>
    
    <main>
        <?php
        if (isset($_POST['nome']) && isset($_POST['semestre']) && isset($_POST['numero'])) {

            $nome = $_POST['nome'];
            $semestre = $_POST['semestre'];
            $numero = $_POST['numero'];
            $semestres_total = 6;

            echo '
            <div class="card shadow text-center">
                <div class="card-body">
                    <h4 class="card-title">Dados do Aluno</h4>
                    <p class="card-text"><strong>Nome:</strong> ' . $nome . '</p>
                    <p class="card-text"><strong>Semestre:</strong> ' . $semestre . '</p>
                    <p class="card-text"><strong>Faltam ' . ($semestres_total - $semestre) . ' Semestres. </p>
                    <p class="card-text"><strong>Número escolhido: </strong>'. $numero . '</p>
                </div>
            </div>';

            
            ?>
            <div class="card shadow text-center">
                <div class="card-body">
                     <h4 class="card-title">Tabuada do <?= $numero?></h4>
                    <?php
                        for($i = 0; $i <= 10; $i++){
                            echo($numero . ' X ' . $i . '= ' . ($numero * $i) . '</br>');
                        }

                    }
                    ?>
                </div>
            </div>
       
       
    </main>
</body>
</html>