<?php

declare(strict_types=1);

use Arkitect\ClassSet;
use Arkitect\CLI\Config;
use Arkitect\Expression\ForClasses\NotDependsOnTheseNamespaces;
use Arkitect\Expression\ForClasses\NotHaveDependencyOutsideNamespace;
use Arkitect\Expression\ForClasses\ResideInOneOfTheseNamespaces;
use Arkitect\Rules\Rule;

return static function (Config $config): void {
    $classSet = ClassSet::fromDir(__DIR__ . '/src');

    $rules = [];

    $rules[] = Rule::allClasses()
        ->that(new ResideInOneOfTheseNamespaces('App\Domain'))
        ->should(new NotHaveDependencyOutsideNamespace('App\Domain', [
            'Symfony\Component',
            'Doctrine\ORM\Mapping',
        ]))
        ->because('the domain layer depends only on itself, Symfony components and the Doctrine mapping');

    $rules[] = Rule::allClasses()
        ->that(new ResideInOneOfTheseNamespaces('App\Application'))
        ->should(new NotDependsOnTheseNamespaces(['App\Infrastructure']))
        ->because('the application layer depends only on the domain layer');

    $rules[] = Rule::allClasses()
        ->that(new ResideInOneOfTheseNamespaces('App\Infrastructure'))
        ->should(new NotDependsOnTheseNamespaces(['App'], ['App\Domain', 'App\Application', 'App\Infrastructure']))
        ->because('the infrastructure layer depends on any package, but only on the domain and application layers of the app');

    $config->add($classSet, ...$rules);
};
