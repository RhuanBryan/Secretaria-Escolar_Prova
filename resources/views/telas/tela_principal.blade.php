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
}

.container {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    background: linear-gradient(145deg, #048300 20%, #1C1C1C 55%);
}

.content {
    background-color: #1C1C1C;
    border-radius: 50px;
    width: 660px;
    height: 60%;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    border: inset #108b00;
    padding: 40px;
}

.title {
    font-size: 33px;
    font-weight: bold;
}

.title-primary {
    color: #048300;
    line-height: 80px;
}

.description {
    font-size: 17px;
    font-weight: 300;
    line-height: 60px;
}

.description-primary {
    color: #ffffff;
}

.quadro {
    width: 100%;
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 20px;
    margin-top: 20px;
}

.card {
    background-color: #ffffff;
    padding: 40px;
    width: calc(50% - 20px);
    border: 1px solid #ddd;
    border-radius: 10px;
    display: flex;
    flex-direction: column;
    align-items: center;
    text-decoration: none;
    color: #007bff;
    transition: transform 0.2s, box-shadow 0.2s;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
}

.card i {
    font-size: 2.5em;
    margin-bottom: 10px;
    color: #007bff;
}

.card a {
    text-decoration: none;
    color: #007bff;
}

.card a:hover {
    color: #0056b3;
}

.btn-exit {
    border-radius: 15px;
    text-transform: uppercase;
    color: #fff;
    font-size: 14px;
    padding: 10px 20px;
    cursor: pointer;
    font-weight: bold;
    background-color: #048300;
    border: 2px solid #1C1C1C;
    transition: background-color .5s, color .5s;
    margin-top: 20px;
    text-decoration: none;
}

.btn-exit:hover {
    background-color: #1C1C1C;
    color: #048300;
    border: 2px solid #004e14;
}

</style>

<body>
    <div class="container">
        <div class="content">
            <div class="title">
                <span class="title-primary">Quadro com Cards</span>
            </div>
            <div class="description description-primary">
                Selecione um card para navegar.
            </div>
            <div class="quadro">
                <a href="{{ route('cadastro_aluno') }}" class="card">
                    <i class="fa-solid fa-users"></i>
                </a>
                <a href="{{ route('cadastro_professor') }}" class="card">
                    <i class="fa-solid fa-chalkboard-user"></i>
                </a>
                <a href="{{ route('cadastro_horario') }}" class="card">
                    <i class="fa-solid fa-calendar-days"></i>
                </a>
                <a href="{{ route('cadastro_turma') }}" class="card">
                    <i class="fa-solid fa-chalkboard"></i>
                </a>
            </div>
            <a href="{{ route('tela_login')}}" class="btn btn-exit">Sair</a>
        </div>
    </div>
</body>
</html>

