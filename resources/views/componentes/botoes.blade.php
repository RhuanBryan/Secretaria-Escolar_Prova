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
            text-decoration: none;
        }

        .btn:hover {
            background-color: #004e14;
        }

        .button-container {
            display: flex;
            justify-content: center; /* Centraliza os botões */
            gap: 10px; /* Espaçamento entre os botões */
            margin-top: 20px; /* Adiciona espaço acima dos botões */
        }

        .button {
            padding: 10px 20px;
            border: none;
            background-color: #007BFF;
            color: white;
            cursor: pointer;
            border-radius: 5px;
            font-size: 16px;
        }

        .button:hover {
            background-color: #0056b3;
        }
    </style>

<div class="button-container">
    <a href="{{ route('tela_principal') }}" class="btn">Voltar</a>
    <a href="{{ route('tela_principal') }}" class="btn">Avançar</a>
</div>