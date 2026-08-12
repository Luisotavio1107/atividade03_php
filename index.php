<!DOCTYPE html>
<html>
<body>

    <h2>Status da Empresa LTDA</h2>

    <?php
    // Lista de empresas
    $empresas = ["Bancada 1", "Escritório TI", "Produtos", "Marketing"];

    // Repetição para mostrar cada empresa
    for ($i = 0; $i < count($empresas); $i++) {
        
        // Se for "Produtos" OU "Marketing", fica Ativa
        if ($empresas[$i] == "Produtos" || $empresas[$i] == "Marketing") {
            echo "<p>" . $empresas[$i] . " - Status: Ativa</p>";
        } else {
            echo "<p>" . $empresas[$i] . " - Status: Inativa</p>";
        }

    }
    ?>

</body>
</html>