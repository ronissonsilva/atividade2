 <?php
 function menu() {
    return "
        <hr>
        <a href='?route=home'>Home</a> |
        <a href='?route=users'>Usuários</a> |
        <a href='?route=products'>Produtos</a> |
        <a href='?route=about'>Sobre</a> |
        <a href='?route=contact'>Contato</a>
    ";
}

 function home_view($message) {
            echo "<h1>Home</h1>";
            echo "<p>$message</p>";
            echo menu();
        }
         function users_view($users) {
            echo "<h1>Usuários</h1><ul>";
            foreach ($users as $user) {
                echo "<li>{$user['nome']}</li>";
            }
            echo "</ul>";
            echo menu();
        }
        function products_view($products) {
            echo "<h1>Produtos</h1><ul>";
            foreach ($products as $product) {
                echo "<li>{$product['nome']} - R$ {$product['preco']}</li>";
            }
            echo "</ul>";
            echo menu();
        }
              function about_view($text) {
            echo "<h1>Sobre</h1>";
            echo "<p>$text</p>";
            echo menu();
        }
            function contact_view($contact) {
            echo "<h1>Contato</h1>";
            echo "<p>Email: {$contact['email']}</p>";
            echo "<p>Telefone: {$contact['telefone']}</p>";
            echo menu();
        } users_controller();
        break;

        function products_controller() {
            $products = products_model();
            products_view($products);
        }