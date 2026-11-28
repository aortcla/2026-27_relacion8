<?php 

class RegistroTexto{

private string $_cadena;
private DateTime $_fechaHora;

public function __construct(string $cadena){
    $this->_cadena = $cadena;
    $this->_fechaHora = new DateTime();
}

public function getCadena():string{
     return $this->_cadena;
}

public function getFechaHora():DateTime{
    return $this->_fechaHora;
}

public function __toString(): string {
    return $this->getCadena(). " (". $this->getFechaHora()->format("d/m/Y H:i:s"). ")";
}

/*Evitar la sobrecarga dinamica*/

    public function __get($name){
        throw new Exception('Esta clase no permite la sobrecarga dinámica');
    }        
    
    public function __set($name, $value){
        throw new Exception('Esta clase no permite la sobrecarga dinámica');
    }

    public function __isset($name){
        throw new Exception('Esta clase no permite la sobrecarga dinámica');
    }

    public function __unset($name){
        throw new Exception('Esta clase no permite la sobrecarga dinámica');
    }

}
?>