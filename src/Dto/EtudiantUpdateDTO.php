<?php

declare(strict_types=1);

namespace App\Dto;

final class EtudiantUpdateDTO
{
    private  $id;
    private  $nom;
    private  $prenom;
    private  $email;
    private  $filiereId;

    public function __construct(
        int $id,
        string $nom,
        string $prenom,
        string $email,
        int $filiereId
    ) {
        $this->id = $id;
        $this->nom = trim($nom);
        $this->prenom = trim($prenom);
        $this->email = trim($email);
        $this->filiereId = $filiereId;
    }

    public function getId()
    {
        return $this->id;
    }

    public function getNom()
    {
        return $this->nom;
    }

    public function getPrenom()
    {
        return $this->prenom;
    }

    public function getEmail()
    {
        return $this->email;
    }

    public function getFiliereId()
    {
        return $this->filiereId;
    }

    public function toArray()
    {
        return [
            'id' => $this->id,
            'nom' => $this->nom,
            'prenom' => $this->prenom,
            'email' => $this->email,
            'filiere_id' => $this->filiereId,
        ];
    }
}
/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

