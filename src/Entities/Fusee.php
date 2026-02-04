<?php

namespace App\Entities;


class Fusee {

    private $nom;
    private $niveauCarburant = 0;
    private $equipage = [];
    private $estLancee = false;

    public function __construct($nom) {
        $this->nom = $nom;
    }

    public function getNom() {
        return $this->nom;
    }

    public function ajouterCarburant($litres) {
    if ($litres < 0) {
        throw new \Exception("Pas de siphonage !");
    }
    $this->niveauCarburant += $litres;
}

    public function embarquerAstronaute($nom) {
        $this->equipage[] = $nom;
    }

    public function getEquipage() {
        return $this->equipage;
    }

    public function decoller() {
        if ($this->niveauCarburant < 100) {
            return "Echec";
        }

        $this->estLancee = true;
        return "Succes";
    }

    public function calculerPortee($fuel) {
        return $fuel * 2.5;
    }

    public function ajouterMembre(string $nom): void {
    
        $this->equipage[] = $nom;
    }   
}