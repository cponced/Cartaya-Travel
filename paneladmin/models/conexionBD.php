<?php
class conexion{
  static public function conectar(){
          $servername = "localhost";
          $database = "cartayatravel"; 
          $username = "root";
          $password = ""; 
      
          $conexion = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
          $conexion->exec("set names utf8");
          return $conexion;
      
  }
}
?>