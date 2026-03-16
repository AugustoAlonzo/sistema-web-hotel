<?php
class ReservaModel extends Query
{

  public function __construct()
  {
    parent::__construct();
  }
  

  public function getDisponible($f_llegada,$f_salida,$habitacion) {
    return $this->selectall("SELECT * FROM reservas 
    WHERE fecha_ingreso <='$f_salida' 
    AND fecha_salida >='$f_llegada'  AND id_habitacion = $habitacion");
  }

  public function getReservasHabitacion($habitacion) {
    return $this->selectall("SELECT * FROM reservas 
    WHERE id_habitacion = $habitacion");
  }

  //RECUPERAR LAS HAITACIONES
  public function getHabitaciones()
  {
    return $this->selectall("SELECT * FROM habitaciones WHERE estado = 1");
  }

   //RECUPERAR LAS HAITACION
   public function getHabitacion($id_habitacion)
   {
     return $this->select("SELECT * FROM habitaciones where id=$id_habitacion");
   }

}
?>