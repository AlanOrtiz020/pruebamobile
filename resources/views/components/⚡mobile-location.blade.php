<?php

use Livewire\Component;
use Livewire\Attributes\On;
use Native\Mobile\Facades\Geolocation;

new class extends Component {
    public $latitude;
    public $longitude;
    public $accuracy;
    public $error;

    public function checkLocationPermission()
    {
        Geolocation::checkPermissions();
    }

    public function requestLocationPermission()
    {
        Geolocation::requestPermissions();
    }

    public function getCurrentLocation()
    {
        Geolocation::getCurrentPosition(true);
    }

    #[On('native-geolocation:location-received')]
    public function handleLocationReceived($payload)
    {
        if ($payload['success']) {
            $this->latitude = $payload['latitude'];
            $this->longitude = $payload['longitude'];
            $this->accuracy = $payload['accuracy'];
            $this->error = null;
        } else {
            $this->error = $payload['error'] ?? 'Ubicación no disponible';
        }
    }

    #[On('native-geolocation:permission-status-received')]
    public function handlePermissionStatus($payload)
    {
        if ($payload['location'] === 'granted') {
            $this->getCurrentLocation();
            return;
        }

        if ($payload['location'] === 'not_determined') {
            Geolocation::requestPermissions();
            return;
        }

        if ($payload['location'] === 'permanently_denied') {
            $this->error = 'Debes habilitar la ubicación desde Ajustes del sistema';
        }
    }

    #[On('native-geolocation:permission-result')]
    public function handlePermissionResult($payload)
    {
        if ($payload['coarseLocation'] === 'granted' || $payload['fineLocation'] === 'granted') {
            $this->getCurrentLocation();
        } else {
            $this->error = 'Permiso de ubicación rechazado';
        }
    }
};
?>


<div>
    {{-- It is quality rather than quantity that matters. - Lucius Annaeus Seneca --}}

    <h2 class="text-lg font-bold">📍 Mi ubicación</h2>

    <button
    wire:click="checkLocationPermission"
    wire:loading.attr="disabled"
    class="
        w-full
        rounded-xl
        bg-blue-600
        px-4 py-3
        text-white font-semibold
        active:scale-95
        transition
        disabled:opacity-60
    "
>
    <span wire:loading.remove>
        📍 Obtener ubicación
    </span>

    <span wire:loading>
        ⏳ Obteniendo ubicación...
    </span>
</button>

    @if ($latitude && $longitude)
        <div class="mt-4">
            <p><strong>Latitud:</strong> {{ $latitude }}</p>
            <p><strong>Longitud:</strong> {{ $longitude }}</p>
            <p><strong>Precisión:</strong> {{ $accuracy }} m</p>
        </div>
    @endif

    @if ($error)
        <p class="text-red-500 mt-2">{{ $error }}</p>
    @endif
</div>
