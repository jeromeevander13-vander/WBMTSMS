@props(['title' => 'Salon Owner Workspace'])

<x-tenant-layout :title="$title">
    {{ $slot }}
</x-tenant-layout>
