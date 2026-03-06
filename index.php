<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicios Formulário</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <div class="container">

        <div class="centro">

            <h1>Exercicios Formulário</h1>

        </div>

        <div class="row">
            <div class="col-4">

                <form action="imc.php" method="POST">
                    <p>Calculador de IMC Corporal</p>
                    <div class="mb-3">
                        <label for="campopeso" class="form-label">Peso do indivíduo (Kg)</label>
                        <input type="step" class="form-control" id="campopeso" aria-describedby="emailHelp"
                            name="txtPeso">
                    </div>
                    <div class="mb-3">
                        <label for="campoaltura" class="form-label">Altura do indivíduo (m)
                        </label>
                        <input type="step" class="form-control" id="campoaltura" name="txtaltura">
                    </div>
                    <div class="final">
                        <button type="reset" class="btn btn-warning">Limpar Dados</button>
                        <button type="submit" class="btn btn-success">Enviar</button>
                    </div>
                </form>
            </div>
            <div class="col-4" id="Borda">
                <p>Faturamento da locadora de veículos</p>
                <form action="locadora.php" method="POST">
                    <div class="mb-3">
                        <label for="campoTcarro" class="form-label">Tipo do carro alugado:</label><br>
                        <input class="radio" type="radio" name="txttipo" value="Popular">Popular<br>
                        <input  class="radio" type="radio" name="txttipo" value="Luxo">Luxo<br>

                    </div>
                    <div class="mb-3">
                        <label for="campoadia" class="form-label">Quantidade de dias de aluguel:
                        </label>
                        <input type="step" class="form-control" id="campoadia" name="txtdia">
                    </div>
                    <div class="mb-3">
                        <label for="campoKM" class="form-label">Quantidade de quilômetros (km)
                        </label>
                        <input type="step" class="form-control" id="campoKM" name="txtKM">
                    </div>
                    <div class="final">
                        <button type="reset" class="btn btn-warning">Limpar Dados</button>
                        <button type="submit" class="btn btn-success">Enviar</button>
                    </div>
                </form>
            </div>
            <div class="col-4">
                <p>Recompensas Saudáveis</p>
                <form action="corporal.php" method="POST">

                    <div class="mb-3">
                        <label for="campoaatvf" class="form-label">Quantas horas você se exercitou esse mês:
                        </label>
                        <input type="step" class="form-control" id="campoaatvf" name="txtatvf">
                    </div>
                    <div class="final">
                        <button type="reset" class="btn btn-warning">Limpar Dados</button>
                        <button type="submit" class="btn btn-success">Enviar</button>

                    </div>

                </form>
            </div>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>