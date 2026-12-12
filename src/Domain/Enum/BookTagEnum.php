<?php

declare(strict_types=1);

namespace App\Domain\Enum;

/**
 * A subject of a book. A book can have several tags.
 */
enum BookTagEnum: string
{
    case AI = 'ai';
    case AI_AGENTS = 'ai-agents';
    case API = 'api';
    case CHESS = 'chess';
    case COGNITIVE_PSYCHOLOGY = 'cognitive-psychology';
    case COLOR = 'color';
    case COMMERCE = 'commerce';
    case COMPUTING_HISTORY = 'computing-history';
    case DEMOCRACY = 'democracy';
    case DEMOGRAPHY = 'demography';
    case DIGITAL_ECONOMY = 'digital-economy';
    case DISINFORMATION = 'disinformation';
    case DYSTOPIA = 'dystopia';
    case ECOLOGY = 'ecology';
    case ENCRYPTION = 'encryption';
    case ENERGY = 'energy';
    case GEOPOLITICS = 'geopolitics';
    case GLOBALIZATION = 'globalization';
    case LANGUAGE = 'language';
    case LOW_TECH = 'low-tech';
    case MATHEMATICS = 'mathematics';
    case OPEN_SOURCE = 'open-source';
    case PHILOSOPHY = 'philosophy';
    case RESOURCES = 'resources';
    case ROBOTS = 'robots';
    case SILICON_VALLEY = 'silicon-valley';
    case SOFTWARE_ARCHITECTURE = 'software-architecture';
    case SPACE = 'space';
    case TIME_TRAVEL = 'time-travel';
    case WASTE = 'waste';
    case WEB = 'web';
}
