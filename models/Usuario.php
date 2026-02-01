<?php

namespace Model;

class Usuario extends ActiveRecord{

    // Base de datos
    protected static $tabla = 'usuarios';
    protected static $columnasDB = ['id', 'nombre', 'apellido', 'email', 'password', 'telefono', 'admin', 'confirmado', 'token'];

    public ?int $id = null;
    public $nombre = null;
    public $apellido = null;
    public $email = null;
    public $password = null;
    public $telefono = null;
    public $admin = 0;
    public $confirmado = 0;
    public $token = null;

    public function __construct($args = []){
        $this->id = $args['id'] ?? null;
        $this->nombre = $args['nombre'] ?? '';
        $this->apellido = $args['apellido'] ?? '';
        $this->email = $args['email'] ?? null;
        $this->password = $args['password'] ?? '';
        $this->telefono = $args['telefono'] ?? '';
        $this->admin = $args['admin'] ?? 0;
        $this->confirmado = $args['confirmado'] ?? 0;
        $this->token = $args['token'] ?? null;
    }

    // Mensajes de validacion para la creación de una cuenta
    public function validarNuevaCuenta(){
        if(!$this->nombre){
            self::$alertas['error'] [] = 'El nombre es Obligatorio';
        }
        if(!$this->apellido){
            self::$alertas['error'] [] = 'El apellido es Obligatorio';
        }
        if(!$this->email){
            self::$alertas['error'] [] = 'El email es Obligatorio';
        }
        if(!$this->password){
            self::$alertas['error'] [] = 'El password es Obligatorio';
        }
        if(strlen($this->password)< 6 ){
            self::$alertas['error'] [] = 'El password debe contener al menos 6 caracteres';
        }

        return self::$alertas;
    }
    // Validar Login
    public function validarLogin() {
        if(!$this->email) {
            self::$alertas['error'][] = 'El email es obligatorio';
        }
        if(!$this->password) {
            self::$alertas['error'][] = 'El password es obligatorio';
        }
        return self::$alertas;
    }
    // Validar Email
    public function validarEmail(){
        if(!$this->email) {
            self::$alertas['error'][] = 'El email es obligatorio';
        }
        return self::$alertas;
    }
    // Validar Password
    public function validarPassword() {
        if(!$this->password) {
            self::$alertas['error'][] = 'El Password es obligatorio';
        }
        if(strlen($this->password) < 6) {
            self::$alertas['error'][] = 'El Password debe tener al menos 6 caracteres';
        }

        return self::$alertas;
    }

    // Revisa si el usuario ya existe
    public function existeUsuario() {
        $query = " SELECT * FROM " . self::$tabla . " WHERE email = '" . $this->email . "' LIMIT 1";

        $resultado = self::$db->query($query);

        if($resultado->num_rows) {
            self::$alertas['error'][] = 'El Usuario ya esta registrado';
        }

        return $resultado;
    }

    public function hashPassword(){
        $this->password = password_hash($this->password, PASSWORD_BCRYPT);
    }

    public function crearToken() {
        $this->token = uniqid();
    }

    public function comprobarPasswordAndVerificado($password) {

        if(!password_verify($password, $this->password)) {
            self::$alertas['error'][] = 'Password Incorrecteo o tu cuenta no ha sido confirmada';
            return false;
        }

        if((int)$this->confirmado !== 1) {
            self::$alertas['error'][] = 'Tu cuenta no ha sido confirmada';
            return false;
        }

        return true;
    }

}