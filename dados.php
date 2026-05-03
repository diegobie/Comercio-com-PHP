<?php
    $itens = [
        ['id'=> 0, 'nome' => "Cropped azul", 'valor' => 69.90 , 'categoria' => "blusas", 'disponibilidade'=> 15,'descricao'=>"Cropped azul - Estampa JUST KISS ME WE CAN TALK LATER", 'imagem' =>'img/cropped.jpg'],
        ['id' => 1, 'nome' => "Camisa oversized Y2K", 'valor' => 119.90, 'categoria' => "blusas", 'disponibilidade'=> 5,'descricao' =>"Camiseta Oversized - Estampa Y2K Los Angeles 23", 'imagem' => 'img/oversized_Y2K.png'],
        ['id'=> 2, 'nome' => "Calça cargo militar", 'valor' => 229.90, 'categoria' =>"calças", 'disponibilidade' => 10,'descricao'=>"Calça Cargo estilo over - Estampa camuflada militar", 'imagem'=> 'img/calca_cargo.jpg'],
        ['id' => 3, 'nome'=> "Calça flare", 'valor' => 179.90, 'categoria' => "calças", 'disponibilidade' => 25,'descricao'=>"Calça flare - Estilo Y2K", 'imagem' => 'img/calca_flare.jpg'],
        ['id' => 4, 'nome' => "Vestido de cetim", 'valor'=> 329.90, 'categoria'=> "vestidos", 'disponibilidade' => 5, 'descricao'=>"Vestido de cetim champagne - Decote em V", 'imagem' => 'img/vestido_cetim.jpg'],
        ['id'=> 5, 'nome'=> "Vestido midi", 'valor'=> 219.90, 'categoria'=>"vestidos", 'disponibilidade'=> 10, 'descricao'=> "Vestido midi verde - Estilo verão", 'imagem' => 'img/vestido_verao.jpg'],
        ['id'=> 6, 'nome'=> "Saia de babados", 'valor'=>99.00, 'categoria' => "saias", 'disponibilidade'=> 0, 'descricao'=> "Saia branca com detalhes em babado", 'imagem'=> 'img/saia_babado.png'],
        ['id'=> 7, 'nome'=> "Saia de bolinhas", 'valor'=> 119.90, 'categoria'=> "saias", 'disponibilidade'=> 20, 'descricao'=> "Saia midi - Estampa de bolinhas", 'imagem'=>'img/saia_bolinha.jpg'],
        // ['id'=> , 'nome'=> "", 'valor'=> , 'categoria'=> "", 'disponibilidade'=> , 'descricao'=> "", 'imagem'=>''],
        ['id'=> 8, 'nome'=> "Short Jeans", 'valor'=> 139.90, 'categoria'=> "shorts", 'disponibilidade'=> 18, 'descricao'=> "Short Jeans curto - cintura baixa", 'imagem'=>'img/short_jeans.jpg'],
        ['id'=> 9, 'nome'=> "Short Adidas", 'valor'=> 124.50, 'categoria'=> "shorts", 'disponibilidade'=> 23, 'descricao'=> "Short Adidas curto -Azul escuro", 'imagem'=>'img/short_adidas.jpg'],
    ];
    $id = $_GET['id'] ?? 0; 
    $produto = $itens[$id];
 

?>