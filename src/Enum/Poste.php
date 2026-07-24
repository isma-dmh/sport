<?php

namespace App\Enum;

enum Poste: string
{
    case Meneur = 'meneur';
    case Arriere = 'arriere';
    case Ailier = 'ailier';
    case AilierFort = 'ailier_fort';
    case Pivot = 'pivot';
}