<?php
namespace App\Models;

class VideojuegoModel {
  public $Id;
  public $Nombre;
  public $Desarrollador;
  public $AnioLanzamiento;
  public $Plataforma;
  public $Precio;
  public $Clasificacion;

  public function obtenerTodos() {
      $v1 = new VideojuegoModel();
      $v1->Id = 1;
      $v1->Nombre = 'The Legend of Zelda: Breath of the Wild';
      $v1->Desarrollador = 'Nintendo';
      $v1->AnioLanzamiento = 2017;
      $v1->Plataforma = 'Nintendo Switch';
      $v1->Precio = 59.99;
      $v1->Clasificacion = 'E10+';

      $v2 = new VideojuegoModel();
      $v2->Id = 2;
      $v2->Nombre = 'The Witcher 3: Wild Hunt';
      $v2->Desarrollador = 'CD Projekt Red';
      $v2->AnioLanzamiento = 2015;
      $v2->Plataforma = 'PC, PS4, Xbox One, Switch';
      $v2->Precio = 39.99;
      $v2->Clasificacion = 'M';

      $v3 = new VideojuegoModel();
      $v3->Id = 3;
      $v3->Nombre = 'Minecraft';
      $v3->Desarrollador = 'Mojang Studios';
      $v3->AnioLanzamiento = 2011;
      $v3->Plataforma = 'PC, Consolas, Móviles';
      $v3->Precio = 29.99;
      $v3->Clasificacion = 'E10+';

      $v4 = new VideojuegoModel();
      $v4->Id = 4;
      $v4->Nombre = 'Grand Theft Auto V';
      $v4->Desarrollador = 'Rockstar Games';
      $v4->AnioLanzamiento = 2013;
      $v4->Plataforma = 'PC, PS3, PS4, PS5, Xbox 360, Xbox One, Xbox Series X/S';
      $v4->Precio = 29.99;
      $v4->Clasificacion = 'M';

      $videojuegos = [$v1, $v2, $v3, $v4];
      return $videojuegos;
    }
}