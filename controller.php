<?php
include "model.php";
include "view.php";
  function home_controller() {
            $message = home_model();
            home_view($message);
        }
  home_controller();
        break;
        
        function users_controller() {
            $users = users_model();
            users_view($users);
        }
          function products_controller() {
            $products = products_model();
            products_view($products);
        }
 function about_controller() {
            $text = about_model();
            about_view($text);
        }
        function contact_controller() {
            $contact = contact_model();
            contact_view($contact);
        }