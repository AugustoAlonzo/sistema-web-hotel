<?php
class PrincipalModel extends Query
{

  public function __construct()
  {
    parent::__construct();
  }
  //RECUPERAR SLIDERS
  public function getSliders()
  {
    return $this->selectall("SELECT * FROM sliders");
  }


  //RECUPERAR LAS HAITACIONES
  public function getHabitaciones()
  {
    return $this->selectall("SELECT * FROM habitaciones WHERE estado=1");
  }

  
}
?>