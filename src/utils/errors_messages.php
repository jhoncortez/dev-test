<?php 

class ErrorMessages {
    public static $email = "El email no es valido";
    public static $name = "El nombre no es valido";

    public function success_snipet () {
        return "<div class='msg success'>Operación realizada con exito</div>";
    }

    public function error_snipet ($message) {
        return "<div class='msg error'>$message</div>";
    }

}