<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atividade de PHP - 10 Exercícios</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Lista de Exercícios PHP</h1>

        <!-- Exercício 1 -->
        <section class="card">
            <h2>1. Tabuada</h2>
            <form action="processa.php" method="POST">
                <input type="hidden" name="exercicio" value="1">
                <label>Digite um número:</label>
                <input type="number" name="num_tabuada" required>
                <button type="submit">Gerar Tabuada</button>
            </form>
        </section>

        <!-- Exercício 2 -->
        <section class="card">
            <h2>2. Calcular Desconto</h2>
            <form action="processa.php" method="POST">
                <input type="hidden" name="exercicio" value="2">
                <label>Preço (R$):</label>
                <input type="number" step="0.01" name="preco" required>
                <label>Porcentagem de Desconto (%):</label>
                <input type="number" step="0.1" name="desconto" required>
                <button type="submit">Calcular</button>
            </form>
        </section>

        <!-- Exercício 3 -->
        <section class="card">
            <h2>3. Aprovação Escolar (Média 5)</h2>
            <form action="processa.php" method="POST">
                <input type="hidden" name="exercicio" value="3">
                <label>Nota 1 (1 a 10):</label>
                <input type="number" step="0.1" min="1" max="10" name="n1" required>
                <label>Nota 2 (1 a 10):</label>
                <input type="number" step="0.1" min="1" max="10" name="n2" required>
                <label>Nota 3 (1 a 10):</label>
                <input type="number" step="0.1" min="1" max="10" name="n3" required>
                <label>Nota 4 (1 a 10):</label>
                <input type="number" step="0.1" min="1" max="10" name="n4" required>
                <button type="submit">Verificar Situação</button>
            </form>
        </section>

        <!-- Exercício 5 -->
        <section class="card">
            <h2>4. Soma dos Quadrados de 3 Números</h2>
            <form action="processa.php" method="POST">
                <input type="hidden" name="exercicio" value="5">
                <label>Número 1:</label>
                <input type="number" name="q1" required>
                <label>Número 2:</label>
                <input type="number" name="q2" required>
                <label>Número 3:</label>
                <input type="number" name="q3" required>
                <button type="submit">Calcular Soma</button>
            </form>
        </section>

        <!-- Exercício 6 -->
        <section class="card">
            <h2>5. Salário Líquido (+10% Gratificação, -20% IR)</h2>
            <form action="processa.php" method="POST">
                <input type="hidden" name="exercicio" value="6">
                <label>Salário Bruto (R$):</label>
                <input type="number" step="0.01" name="salario_bruto" required>
                <button type="submit">Calcular Salário Líquido</button>
            </form>
        </section>

        <!-- Exercício 7 -->
        <section class="card">
            <h2>6. Média Aritmética (Aprovado/Retido/Exame)</h2>
            <form action="processa.php" method="POST">
                <input type="hidden" name="exercicio" value="7">
                <label>Nota 1:</label>
                <input type="number" step="0.1" name="nota1" required>
                <label>Nota 2:</label>
                <input type="number" step="0.1" name="nota2" required>
                <label>Nota 3:</label>
                <input type="number" step="0.1" name="nota3" required>
                <label>Nota 4:</label>
                <input type="number" step="0.1" name="nota4" required>
                <button type="submit">Calcular Média</button>
            </form>
        </section>

        <!-- Exercício 8 -->
        <section class="card">
            <h2>7. Maior e Menor de 3 Números</h2>
            <form action="processa.php" method="POST">
                <input type="hidden" name="exercicio" value="8">
                <label>Número 1:</label>
                <input type="number" name="num1" required>
                <label>Número 2:</label>
                <input type="number" name="num2" required>
                <label>Número 3:</label>
                <input type="number" name="num3" required>
                <button type="submit">Verificar Extremos</button>
            </form>
        </section>

        <!-- Exercício 9 -->
        <section class="card">
            <h2>8. Soma dos Ímpares no Intervalo</h2>
            <form action="processa.php" method="POST">
                <input type="hidden" name="exercicio" value="9">
                <label>Valor Inicial:</label>
                <input type="number" name="inicio_soma" required>
                <label>Valor Final:</label>
                <input type="number" name="fim_soma" required>
                <button type="submit">Calcular Soma Ímpares</button>
            </form>
        </section>

        <!-- Exercício 10 -->
        <section class="card">
            <h2>9. Par ou Ímpar</h2>
            <form action="processa.php" method="POST">
                <input type="hidden" name="exercicio" value="10">
                <label>Digite um número:</label>
                <input type="number" name="num_par_impar" required>
                <button type="submit">Verificar</button>
            </form>
        </section>

        <!-- Exercício 11 -->
        <section class="card">
            <h2>10. Calculadora Básica</h2>
            <form action="processa.php" method="POST">
                <input type="hidden" name="exercicio" value="11">
                <label>Valor 1:</label>
                <input type="number" step="any" name="calc_v1" required>
                <label>Operador:</label>
                <select name="operador" required>
                    <option value="+">+</option>
                    <option value="-">-</option>
                    <option value="*">*</option>
                    <option value="/">/</option>
                </select>
                <label>Valor 2:</label>
                <input type="number" step="any" name="calc_v2" required>
                <button type="submit">Calcular</button>
            </form>
        </section>
    </div>
</body>
</html>
