<?php 
class Validaciones {
    // validar email
    public static function validar_email($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    }
    //validar nombre
    public static function validar_nombre($nombre) {
        return preg_match('/^[a-zA-Z\s]+$/', $nombre);
    }

}   