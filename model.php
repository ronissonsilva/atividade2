<?php
function home_model() {
            return "Bem-vindo ao sistema MVC procedural!";
        }
        function users_model() {
            return [
                ["id" => 1, "nome" => "João"],
                ["id" => 2, "nome" => "Maria"],
                ["id" => 3, "nome" => "Carlos"]
            ];
        }
        function products_model() {
            return [
                ["id" => 1, "nome" => "Notebook", "preco" => 3500],
                ["id" => 2, "nome" => "Mouse", "preco" => 120],
                ["id" => 3, "nome" => "Teclado", "preco" => 250]
            ];
        }
         function about_model() {
            return "Este é um sistema de exemplo usando MVC procedural.";
        }
        function contact_model() {
            return [
                "email" => "contato@site.com",
                "telefone" => "(11) 99999-9999"
            ];
        }


?>