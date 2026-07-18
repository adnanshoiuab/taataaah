<?php

namespace App\Enums;

enum SkillType: string
{
    case Reading = 'reading';
    case Writing = 'writing';
    case Listening = 'listening';
    case PhoneticAwareness = 'phonetic_awareness';

    /**
     * Get a human-readable label for the skill type.
     */
    public function label(): string
    {
        return match ($this) {
            self::Reading => 'Reading',
            self::Writing => 'Writing',
            self::Listening => 'Listening',
            self::PhoneticAwareness => 'Phonetic Awareness',
        };
    }
}
