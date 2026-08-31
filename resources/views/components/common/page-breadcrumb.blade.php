@props(['pageTitle' => 'Page', 'items' => []])

<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <h2 class="text-xl font-semibold text-gray-800 dark:text-white/90">
        {{ $pageTitle }}
    </h2>
    <x-common.breadcrumb :items="$items" :pageTitle="$pageTitle" />
</div>

