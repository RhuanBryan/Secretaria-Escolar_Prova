<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

<style>
@import url('https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;700&display=swap');

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Open Sans', sans-serif;
    background: linear-gradient(145deg, #048300 20%, #1C1C1C 55%);
}

.container {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

.content {
    background-color: #1C1C1C;
    border-radius: 20px;
    width: 500px;
    padding: 40px;
    box-shadow: 0px 0px 10px 0px rgba(0,0,0,0.75);
    border: inset #108b00;
}

.title {
    text-align: center;
    margin-bottom: 30px;
}

.title-primary {
    color: #048300;
}

.description {
    color: #fff;
    font-size: 18px;
    margin-bottom: 5px;
}

.form-group {
    margin-bottom: 20px;
}

input[type="text"],
input[type="number"] {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 5px;
    background-color: #fff;
}

input[type="text"]:focus,
input[type="number"]:focus {
    outline: none;
    border-color: #048300;
}

.btn {
    display: block;
    width: 100%;
    padding: 10px;
    background-color: #048300;
    color: #fff;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.btn:hover {
    background-color: #004e14;
}

</style>

<body>
    <div class="container">
        <div class="content">
            <div class="title">
                <h1 class="title-primary">Cadastro do aluno</h1>
            </div>
            <form action="submit.php" method="POST">
                <div class="form-group">
                    <label for="nome" class="description">Nome:</label>
                    <input type="text" id="nome" name="nome" placeholder="Ex: Rhuan Bryan Feliciano Gomes" maxlength="50" required>
                </div>
                <div class="form-group">
                    <label for="cpf" class="description">CPF:</label>
                    <input type="text" id="cpf" name="cpf" maxlength="14" placeholder="Ex: 123.456.789-00" oninput="mascaraCPF(this)" required>
                </div>
                <div class="form-group">
                    <label for="idade" class="description">Idade:</label>
                    <input type="number" id="idade" name="idade" maxlength="2" placeholder="Ex: 19" required>
                </div>
                <div class="form-group">
                    <label for="matricula" class="description">Matrícula:</label>
                    <input type="text" id="matricula" name="matricula" maxlength="50" placeholder="Ex: Não sei" required>
                </div>
                
                @include('componentes.botoes')

            </form>
        </div>
    </div>
</body>

<script>
    function mascaraCPF(input) {
        let value = input.value.replace(/\D/g, ''); // Remove caracteres não numéricos
        if (value.length > 3 && value.length <= 6) {
            value = value.replace(/(\d{3})(\d+)/, '$1.$2');
        } else if (value.length > 6 && value.length <= 9) {
            value = value.replace(/(\d{3})(\d{3})(\d+)/, '$1.$2.$3');
        } else if (value.length > 9) {
            value = value.replace(/(\d{3})(\d{3})(\d{3})(\d{1,2})/, '$1.$2.$3-$4');
        }
        input.value = value;
    }
</script>
