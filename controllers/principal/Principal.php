<?php
class Principal extends Controller{
public function __construct( ){
 parent::__construct();

}
 

    public function index() {
        $data['title']= 'Página Principal';
        //TRAER SLIDERS
        $data['sliders']=$this ->model->getSliders();
        //TRAER Habitaciones
        $data['habitaciones']=$this ->model->getHabitaciones();
       $this->views->getView('index',$data);
    }
  
  }
 