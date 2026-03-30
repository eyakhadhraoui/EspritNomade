<?php

class Paquet{
  //  private int $id_paquet;
    private string $Destination_Name;
    private float $Price;
    private string $Start_date;
    private string $End_date;
    private string $Image;
    private string $Details;

   
     public function __construct($Destination_Name,$Price,$Start_date,$End_date,$Image,$Details){
      // $this->id_paquet=$id_paquet;
       $this->Destination_Name=$Destination_Name;
       $this->Price=$Price;
       $this->Start_date=$Start_date;
       $this->End_date=$End_date;
       $this->Image=$Image;
       $this->Details=$Details;
      

     }

    
    public function getDestination_Name(){
        return  $this->Destination_Name;
    }

    public function getPrice(){
        return $this->Price;
    }
    public function getStart_date(){
        return  $this->Start_date;
    }

    public function getEnd_date(){
        return $this->End_date;
    }

    public function getImage(){
        return  $this->Image;
    }
    public function getDetails(){
        return  $this->Details;
    }
 



}




?>