<?php

namespace App\Enums;

enum AnimeStatus: string
{
    case Watching = 'watching';   // Currently watching
    case Completed = 'completed'; // Finished all available episodes
    case Paused = 'paused';       // Temporarily stopped
    case Dropped = 'dropped';     // Abandoned
    case Planned = 'planned';     // Want to watch later

    /**
     * French label for display in the UI (identifiers stay in English).
     */
    public function label(): string
    {
        return match ($this) {
            self::Watching => 'En cours',
            self::Completed => 'Terminé',
            self::Paused => 'En pause',
            self::Dropped => 'Abandonné',
            self::Planned => 'Prévu',
        };
    }
}
