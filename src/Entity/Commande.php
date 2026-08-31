<?php

namespace app\Entity;


class Commande extends AbstractEntity 
{
    private float $prix_final;
    private ?bool $reduction_appliquee;

    public function __construct(float $prix_final,bool $reduction_appliquee) 
    {
        parent::__construct(); 
        $this->prix_final = $prix_final;
        $this->reduction_appliquee = null;
    }

    public function getPrixFinal(): float 
    {
        return $this->prix_final;
    }

    public function setPrixFinal(float $prix_final): self 
    {
        return $this->prix_final = $prix_final;
        
    }


    public function getReductionAppliquee()
    {
        return $this->reduction_appliquee;
    }


    public function setReductionAppliquee($reduction_appliquee): self
    {
        return $this->reduction_appliquee = $reduction_appliquee;

    }
}