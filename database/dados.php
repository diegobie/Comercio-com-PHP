<?php
    $itens = [
        ['id'=> 0, 'nome' => "Cropped azul", 'valor' => 69.90 , 'categoria' => "blusas", 'disponibilidade'=> 15,'descricao'=>"Cropped azul - Estampa JUST KISS ME WE CAN TALK LATER", 'imagem' =>'img/cropped.jpg'],
        ['id' => 1, 'nome' => "Camisa oversized Y2K", 'valor' => 119.90, 'categoria' => "blusas", 'disponibilidade'=> 0,'descricao' =>"Camiseta Oversized - Estampa Y2K Los Angeles 23", 'imagem' => 'img/oversized_Y2K.png'],
        ['id'=> 2, 'nome'=> "Cropped preto", 'valor'=> 55.90, 'categoria'=> "blusas", 'disponibilidade'=> 32, 'descricao'=> "Cropped preto - ArlselsM", 'imagem'=>'img/cropped_preto.jpg'],
        ['id'=> 3, 'nome' => "Calça cargo militar", 'valor' => 229.90, 'categoria' =>"calças", 'disponibilidade' => 10,'descricao'=>"Calça Cargo estilo over - Estampa camuflada militar", 'imagem'=> 'img/calca_cargo.jpg'],
        ['id' => 4, 'nome'=> "Calça flare", 'valor' => 179.90, 'categoria' => "calças", 'disponibilidade' => 25,'descricao'=>"Calça flare - Estilo Y2K", 'imagem' => 'img/calca_flare.jpg'],
        ['id'=> 5, 'nome'=> "Calça alfaiataria", 'valor'=> 259.90, 'categoria'=> "calças", 'disponibilidade'=> 8, 'descricao'=> "Calça de alfaiataria - Cinza", 'imagem'=>'img/calca_alfaiataria.jpg'],
        ['id' => 6, 'nome' => "Vestido de cetim", 'valor'=> 329.90, 'categoria'=> "vestidos", 'disponibilidade' => 0, 'descricao'=>"Vestido de cetim champagne - Decote em V", 'imagem' => 'img/vestido_cetim.jpg'],
        ['id'=> 7, 'nome'=> "Vestido midi", 'valor'=> 219.90, 'categoria'=>"vestidos", 'disponibilidade'=> 10, 'descricao'=> "Vestido midi verde - Estilo verão", 'imagem' => 'img/vestido_verao.jpg'],
        ['id'=> 8, 'nome'=> "Vestido xadrez", 'valor'=> 175.50, 'categoria'=> "vestidos", 'disponibilidade'=> 17, 'descricao'=> "Vestido curto - Estampa xadrez", 'imagem'=>'img/vestido_xadrez.jpg'],
        ['id'=> 9, 'nome'=> "Saia de babados", 'valor'=>99.00, 'categoria' => "saias", 'disponibilidade'=> 0, 'descricao'=> "Saia branca com detalhes em babado", 'imagem'=> 'img/saia_babado.png'],
        ['id'=> 10, 'nome'=> "Saia de bolinhas", 'valor'=> 119.90, 'categoria'=> "saias", 'disponibilidade'=> 20, 'descricao'=> "Saia midi - Estampa de bolinhas", 'imagem'=>'img/saia_bolinha.jpg'],
        ['id'=> 11, 'nome'=> "Saia preta", 'valor'=> 89.90, 'categoria'=> "saias", 'disponibilidade'=> 34, 'descricao'=> "Saia preta - Básica", 'imagem'=>'img/saia_preta.jpg'],
        ['id'=> 12, 'nome'=> "Short xadrez", 'valor'=> 75.50, 'categoria'=> "shorts", 'disponibilidade'=> 0, 'descricao'=> "Short curto -Estampa xadrez vermelho/branco", 'imagem'=>'img/short_xadrez.jpg'],
        ['id'=> 13, 'nome'=> "Short alfaiataria", 'valor'=> 105.90, 'categoria'=> "shorts", 'disponibilidade'=> 9, 'descricao'=> "Short de alfaiataria - Preto", 'imagem'=>'img/short_alfaiataria.jpg'],
        ['id'=> 14, 'nome'=> "Short Jeans", 'valor'=> 139.90, 'categoria'=> "shorts", 'disponibilidade'=> 18, 'descricao'=> "Short Jeans curto - cintura baixa", 'imagem'=>'img/short_jeans.jpg'],
        ['id'=> 15, 'nome'=> "Short Adidas", 'valor'=> 124.50, 'categoria'=> "shorts", 'disponibilidade'=> 23, 'descricao'=> "Short Adidas curto -Azul escuro", 'imagem'=>'img/short_adidas.jpg'],
    ];

    $categorias = [
        ['id' => 'tudo', 'nome' => "Todos"],
        ['id' => 'blusas', 'nome' => "Blusas"],
        ['id' => 'calças', 'nome' => "Calças"],
        ['id' => 'vestidos', 'nome' => "Vestidos"],
        ['id' => 'saias', 'nome' => "Saias"],
        ['id' => 'shorts', 'nome' => "Shorts"]
    ];

    $id = $_GET['id'] ?? 0; 
    $produto = $itens[$id];
 

?>