<?php
namespace app\Entity;

abstract class AbstractEntity 
{
    protected int $ID;
    protected DateTime $date_creation;

    public function __construct(DateTime $date_creation,int $ID) 
    {
        $this->date_creation = new \DateTime(); 
        $this->ID = $ID; 
    }
}