<?php
class Query extends Conexion{
    
    private $pdo, $conexion, $sql, $datos;

    public function __construct(){
        $this->pdo = new Conexion();
        $this->conexion = $this->pdo->conect();
    }

    public function select(string $sql){
        $this->sql = $sql;
        $resultado = $this->conexion->prepare($this->sql);
        $resultado->execute();
        $data= $resultado->fetchAll(PDO::FETCH_ASSOC);
        return $data;
    }

}

?>
