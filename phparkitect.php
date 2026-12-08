<?php

declare(strict_types=1);

use Arkitect\ClassSet;
use Arkitect\CLI\Config;
use Arkitect\Expression\ForClasses\HaveNameMatching;
use Arkitect\Expression\ForClasses\IsEnum;
use Arkitect\Expression\ForClasses\IsInterface;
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
            'Doctrine\Common\Collections',
        ]))
        ->because('the domain layer depends only on itself, Symfony components, the Doctrine mapping and collections');

    $rules[] = Rule::allClasses()
        ->that(new ResideInOneOfTheseNamespaces('App\Application'))
        ->should(new NotDependsOnTheseNamespaces(['App\Infrastructure']))
        ->because('the application layer depends only on the domain layer');

    $rules[] = Rule::allClasses()
        ->that(new ResideInOneOfTheseNamespaces('App\Infrastructure'))
        ->should(new NotDependsOnTheseNamespaces(['App'], ['App\Domain', 'App\Application', 'App\Infrastructure']))
        ->because('the infrastructure layer depends on any package, but only on the domain and application layers of the app');

    $rules[] = Rule::allClasses()
        ->that(new IsEnum())
        ->should(new HaveNameMatching('*Enum'))
        ->because('the name of an enum ends with Enum');

    $rules[] = Rule::allClasses()
        ->that(new IsInterface())
        ->should(new HaveNameMatching('*Interface'))
        ->because('the name of an interface ends with Interface');

    // Each kind of class has its folder, named after the suffix: Command/FooCommand, Query/FooQuery...
    foreach (['Command', 'Query', 'Handler', 'DTO'] as $kind) {
        $rules[] = Rule::allClasses()
            ->that(new ResideInOneOfTheseNamespaces('App\\*\\' . $kind))
            ->should(new HaveNameMatching('*' . $kind))
            ->because(sprintf('the name of a class in a %s folder ends with %s', $kind, $kind));

        $rules[] = Rule::allClasses()
            ->that(new HaveNameMatching('*' . $kind))
            ->should(new ResideInOneOfTheseNamespaces('App\\*\\' . $kind))
            ->because(sprintf('a class whose name ends with %s is in a %s folder', $kind, $kind));
    }

    $config->add($classSet, ...$rules);
};
