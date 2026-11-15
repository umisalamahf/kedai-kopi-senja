@props(['status'])

<x-lencana :penuh="$status === 'Baru'">{{ $status }}</x-lencana>
