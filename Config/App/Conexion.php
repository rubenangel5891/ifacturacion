<?php
class Conexion{
    private $conect;
    public function __construct(){
        $pdo = "mysql:host=".host.";dbname=".db.";charset=".charset."";
        try{
            $this->conect = new PDO($pdo, user, password);
            $this->conect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }catch (PDOException $e){
            echo "error en la conexión: ".$e->getMessage();
        }
    }

    public function conect(){
        return $this->conect;
    }

}
?>