<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DegustaWeb</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" 
    rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/estilo.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="shortcut icon" href="includes/logo.ico" type="image/x-icon">
    <style>
a{
    font-weight: bold;
    font-size: 20px;
 }
 
svg{
    width: 30px;
    height: 30px;
    margin-left: 20px;
    color: white;

}

    #l-carrinho{
        width: 27px;
        height: 29px;
        
    }
    
#logo{
    height: 50px;
    width: 50px;;
}
</style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="dispersao container">
            <a class="navbar-brand text-white" href="index.php"><img src="includes/logo.png" alt="" id="logo">DegustaWeb</a>
            <div class="d-flex">
            <a class="nav-link" href="cardapio.php" title=""><img src="./img/cardapio.png" id="l-carrinho"></a>
<a href="./carrinho.php"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-cart3" viewBox="0 0 16 16">
  <path d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .49.598l-1 5a.5.5 0 0 1-.465.401l-9.397.472L4.415 11H13a.5.5 0 0 1 0 1H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5M3.102 4l.84 4.479 9.144-.459L13.89 4zM5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4m7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4m-7 1a1 1 0 1 1 0 2 1 1 0 0 1 0-2m7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2"/>
</svg><span class="carrinho-badge badge bg-danger">0</span></a>
</div>
</div>    
    </nav>