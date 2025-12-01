<?php
class operacions {

    public function suma($op1, $op2){
        return $op1 + $op2;
    }

    public function resta($op1, $op2){
        return $op1 - $op2;
    }

    public function multiplicacio($op1, $op2){
        return $op1 * $op2;
    }

    public function division($op1, $op2){
        if ($op2 == 0) throw new InvalidArgumentException("No es pot dividir per zero");
        return $op1 / $op2;
    }

    public function potencia($op1, $op2){
        return $op1 ** $op2;
    }
}
?>
