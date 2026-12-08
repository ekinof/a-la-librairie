<?php

declare(strict_types=1);

use Arkitect\ClassSet;
use Arkitect\CLI\Config;
use Arkitect\Expression\ForClasses\NotDependsOnTheseNamespaces;
use Arkitect\Expression\ForClasses\ResideInOneOfTheseNamespaces;
use Arkitect\Rules\Rule;

return static function (Config $config): void {
    $classSet = ClassSet::fromDir(__DIR__ . '/src');

    $rules = [];

    $rules[] = Rule::allClasses()
        ->that(new ResideInOneOfTheseNamespaces('App\*\Domain'))
        ->should(new NotDependsOnTheseNamespaces(['App\*\Application', 'App\*\Infrastructure', 'App\*\UI']))
        ->because('the domain layer does not depend on the other layers');

    $rules[] = Rule::allClasses()
        ->that(new ResideInOneOfTheseNamespaces('App\*\Application'))
        ->should(new NotDependsOnTheseNamespaces(['App\*\Infrastructure', 'App\*\UI']))
        ->because('the application layer depends only on the domain layer');

    $rules[] = Rule::allClasses()
        ->that(new ResideInOneOfTheseNamespaces('App\*\Infrastructure'))
        ->should(new NotDependsOnTheseNamespaces(['App\*\UI']))
        ->because('the infrastructure layer does not depend on the UI layer');

    $config->add($classSet, ...$rules);
};
