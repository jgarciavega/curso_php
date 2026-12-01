<?php

$sale = new Sale(10.5, date('Y-m-d'));
print_r($sale);

class Sale{
  
  public $total;
  public $date;
  public static $count;



    //dectructor
  public function __destruct(){
    echo "Se ha destruido la venta";
  }

  
  public function __construct($total, $date){
    $this->total = $total;
    $this->date = $date;
    echo "Se ha creado una nueva venta";
    self::$count++;//llamar la variable estatica de la clase
  }
 

  public function createInvoice(){
    echo "Factura creada con total: " . $this->total . " y fecha: " . $this->date;
  }

  }

