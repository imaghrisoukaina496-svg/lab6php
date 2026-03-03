<?php

declare(strict_types=1);

namespace App\Dto;

final class FiliereCreateDTO
{
    private $code;
    private $libelle;

    public function __construct( $code,  $libelle)
    {
        $this->code = trim($code);
        $this->libelle = trim($libelle);
    }

    public function getCode()
    {
        return $this->code;
    }

    public function getLibelle()
    {
        return $this->libelle;
    }
}
/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

