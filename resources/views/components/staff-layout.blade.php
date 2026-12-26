@props(['title' => 'Staff Workspace'])

<x-tenant-layout :title="$title">
    {{ $slot }}
</x-tenant-layout>