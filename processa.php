<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $exercicio = $_POST['exercicio'];

    echo "<!DOCTYPE html>
    <html lang='pt-BR'>
    <head>
        <meta charset='UTF-8'>
        <title>Resultado - Ex $exercicio</title>
        <link rel='preconnect' href='https://googleapis.com'>
        <link rel='preconnect' href='https://gstatic.com' crossorigin>
        <link href='https://googleapis.com/css2?family=Inter:wght@400;500;600&display=swap' rel='stylesheet'>
        <link rel='stylesheet' href='style.css'>
    </head>
    <body class='center-container'>
        <div class='php-response'>
            <h2><span>Ex $exercicio</span> Resultado</h2><br>";

    switch ($exercicio) {
        case 1:
            $num = intval($_POST['num_tabuada']);
            echo "<p>Tabuada do <strong>$num</strong></p>";
            echo "<div style='text-align: left; max-width: 110px; margin: 10px auto; font-family: monospace; font-size: 0.9rem; line-height: 1.4;'>";
            for ($i = 1; $i <= 10; $i++) {
                echo sprintf("%02d × %d = %02d<br>", $i, $num, ($num * $i));
            }
            echo "</div>";
            break;

        case 2:
            $preco = floatval($_POST['preco']);
            $desconto = floatval($_POST['desconto']);
            $valor_desconto = $preco * ($desconto / 100);
            $preco_final = $preco - $valor_desconto;
            echo "<p>Original: R$ " . number_format($preco, 2, ',', '.') . "</p>";
            echo "<p>Desconto: " . $desconto . "% (-R$ " . number_format($valor_desconto, 2, ',', '.') . ")</p>";
            echo "<h3 style='color: #10b981;'>Total: R$ " . number_format($preco_final, 2, ',', '.') . "</h3>";
            break;

        case 3:
            $n1 = floatval($_POST['n1']);
            $n2 = floatval($_POST['n2']);
            $n3 = floatval($_POST['n3']);
            $n4 = floatval($_POST['n4']);
            $media = ($n1 + $n2 + $n3 + $n4) / 4;
            echo "<p>Média: " . number_format($media, 1) . "</p>";
            if ($media >= 5) {
                echo "<h3 style='color: #10b981;'>Aprovado</h3>";
            } else {
                echo "<h3 style='color: #ef4444;'>Reprovado</h3>";
            }
            break;

        case 5:
            $q1 = intval($_POST['q1']);
            $q2 = intval($_POST['q2']);
            $q3 = intval($_POST['q3']);
            $soma_quadrados = ($q1 ** 2) + ($q2 ** 2) + ($q3 ** 2);
            echo "<p>Cálculo: $q1² + $q2² + $q3²</p>";
            echo "<h3>Resultado: $soma_quadrados</h3>";
            break;

        case 6:
            $bruto = floatval($_POST['salario_bruto']);
            $gratificacao = $bruto * 0.10;
            $imposto = $bruto * 0.20;
            $liquido = $bruto + $gratificacao - $imposto;
            echo "<p>Bruto: R$ " . number_format($bruto, 2, ',', '.') . "</p>";
            echo "<p>Gratif. (+10%): R$ " . number_format($gratificacao, 2, ',', '.') . "</p>";
            echo "<p>Imposto (-20%): R$ " . number_format($imposto, 2, ',', '.') . "</p>";
            echo "<h3 style='color: #3b82f6;'>Líquido: R$ " . number_format($liquido, 2, ',', '.') . "</h3>";
            break;

        case 7:
            $nota1 = floatval($_POST['nota1']);
            $nota2 = floatval($_POST['nota2']);
            $nota3 = floatval($_POST['nota3']);
            $nota4 = floatval($_POST['nota4']);
            $ma = ($nota1 + $nota2 + $nota3 + $nota4) / 4;
            echo "<p>Média (MA): " . number_format($ma, 1) . "</p>";
            if ($ma >= 6) {
                echo "<h3 style='color: #10b981;'>Aprovado</h3>";
            } elseif ($ma < 3) {
                echo "<h3 style='color: #ef4444;'>Retido</h3>";
            } else {
                echo "<h3 style='color: #f59e0b;'>Exame</h3>";
            }
            break;

        case 8:
            $num1 = intval($_POST['num1']);
            $num2 = intval($_POST['num2']);
            $num3 = intval($_POST['num3']);
            echo "<p>Mínimo: <strong>" . min($num1, $num2, $num3) . "</strong></p>";
            echo "<p>Máximo: <strong>" . max($num1, $num2, $num3) . "</strong></p>";
            break;

        case 9:
            $inicio = intval($_POST['inicio_soma']);
            $fim = intval($_POST['fim_soma']);
            $min = min($inicio, $fim);
            $max = max($inicio, $fim);
            $soma = 0;
            for ($i = $min; $i <= $max; $i++) {
                if ($i % 2 != 0) $soma += $i;
            }
            echo "<p>Intervalo: $min a $max</p>";
            echo "<h3>Soma Ímpares: $soma</h3>";
            break;

        case 10:
            $num = intval($_POST['num_par_impar']);
            $tipo = ($num % 2 == 0) ? "PAR" : "ÍMPAR";
            echo "<h3>$num é $tipo</h3>";
            break;

        case 11:
            $v1 = floatval($_POST['calc_v1']);
            $v2 = floatval($_POST['calc_v2']);
            $op = $_POST['operador'];
            $resultado = 0;
            $erro = false;
            switch ($op) {
                case '+': $resultado = $v1 + $v2; break;
                case '-': $resultado = $v1 - $v2; break;
                case '*': $resultado = $v1 * $v2; break;
                case '/': 
                    if ($v2 != 0) {
                        $resultado = $v1 / $v2;
                    } else {
                        $erro = true;
                        $msg_erro = "Divisão por zero";
                    }
                    break;
            }
            if ($erro) {
                echo "<h3 style='color: #ef4444;'>$msg_erro</h3>";
            } else {
                echo "<h3>$v1 $op $v2 = $resultado</h3>";
            }
            break;
    }

    echo "<br><a href='index.html' class='back-btn'>Voltar</a>
        </div>
    </body>
    </html>";
}
?>
