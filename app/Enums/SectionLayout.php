<?php

namespace App\Enums;

/**
 * Tata letak sebuah Bagian. Sengaja hanya empat, sama seperti di mono.
 */
enum SectionLayout: string
{
    case List = 'list';
    case Story = 'story';
    case Cards = 'cards';
    case Posters = 'posters';
}
