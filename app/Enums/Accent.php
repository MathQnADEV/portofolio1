<?php

namespace App\Enums;

/**
 * Pasangan warna sebuah Bagian. Nilainya sama dengan `data-aksen` di app.css.
 */
enum Accent: string
{
    case Ember = 'bara';
    case Snow = 'salju';
    case Brass = 'kuningan';
    case Brick = 'bata';
    case Leaf = 'daun';
}
