<template>
    <section class="hero">
        <div class="hero__text">
            <p class="prompt">$ git checkout {{ $route.path }}</p>
            <h1 class="hero__title">{{ $t('notFound.title') }}</h1>
            <p class="hero__lead">{{ $t('notFound.lead') }}</p>
            <p><RouterLink :to="{ name: 'timeline' }" class="accent">{{ $t('notFound.back') }}</RouterLink></p>
        </div>
    </section>
</template>
