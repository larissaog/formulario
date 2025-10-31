
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PrimeiroFormularioStyle</title>
    <link rel="stylesheet" href="formulario.css">
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
</head>
<body>
    <header>
        <nav>
           <div class="img-text"><img src="php.png" alt="img" height="50px"><p class="p-header">MicroBlog</p></div> 
        </nav>
    </header>
<div class="geral">
    <div class="title">Formulário de Teste</div>
    <form action="formulario.php" method="POST">
        <label for="" id="name" >Nome: <br></label>
        <input type="text" name="nome" id="name" required >

        <legend id="mensag">Mensagem:</legend>
        <textarea name="mensagem"  cols="50" rows="10" required ></textarea>
        <br>
       <div class="button"><button class=button-form>enviar</button></div> 
    </form>
</div>    
</body>
</html>


<?php

$nome=$_POST['nome']??'';
$mensagem=$_POST['mensagem']??'';
echo "Nome: " .htmlspecialchars($nome). "! <br>";
echo "mensagem: " .htmlspecialchars($mensagem)."!";


?>