<?php

use Livewire\Component;
use Native\Mobile\Facades\Camera;
use Native\Mobile\Attributes\OnNative;
use Native\Mobile\Events\Camera\PhotoTaken;
use Native\Mobile\Events\Camera\VideoRecorded;
use Illuminate\Support\Facades\Storage;

new class extends Component {
    public $photoPath = '';
    public $videoPath = '';

    public function openCamera(): void
    {
        Camera::getPhoto();
    }

    public function openVideo(): void
    {
        Camera::recordVideo(['maxDuration' => 30]); // 30 segundos máximo
    }

    #[OnNative(PhotoTaken::class)]
    public function handlePhotoTaken(string $path): void
    {
        $this->processPhoto($path);
        $stored = Storage::putFile('photos', $path);
        $this->photoPath = Storage::url($stored);
    }

    #[OnNative(VideoRecorded::class)]
    public function handleVideoRecorded(string $path): void
    {
        $stored = Storage::putFile('videos', $path);
        $this->videoPath = Storage::url($stored);
    }
};
?>

<div>
    <div class="grid grid-cols-2 gap-3">
        <button
            wire:click="openCamera"
            wire:loading.attr="disabled"
            class="flex flex-col items-center justify-center gap-1 h-24 rounded-xl bg-blue-600 text-white font-medium active:scale-95 transition"
        >
            <span class="text-2xl">📸</span>
            <span class="text-sm">Tomar foto</span>
        </button>

        <button
            wire:click="openVideo"
            wire:loading.attr="disabled"
            class="flex flex-col items-center justify-center gap-1 h-24 rounded-xl bg-green-600 text-white font-medium active:scale-95 transition"
        >
            <span class="text-2xl">🎥</span>
            <span class="text-sm">Grabar video</span>
        </button>
    </div>

    {{-- Loading feedback --}}
    <div wire:loading class="text-center text-sm text-gray-500">
        Abriendo cámara…
    </div>

    @if ($photoPath)
        <div class="mt-4 space-y-2">
            <p class="text-sm font-medium">📷 Foto tomada</p>
            <img
                src="{{ $photoPath }}"
                class="w-full rounded-xl shadow"
            />
        </div>
    @endif

    @if ($videoPath)
        <div class="mt-4 space-y-2">
            <p class="text-sm font-medium">🎬 Video grabado</p>
            <video
                src="{{ $videoPath }}"
                controls
                class="w-full rounded-xl shadow"
            ></video>
        </div>
    @endif
    {{--<button wire:click="openCamera" class="px-4 py-2 bg-blue-500 text-white rounded">
        📸 Tomar foto
    </button>

    <button wire:click="openVideo" class="px-4 py-2 bg-green-500 text-white rounded ml-2">
        🎥 Grabar video
    </button>

    @if ($photoPath)
        <div class="mt-4">
            <p>Foto tomada:</p>
            <img src="{{ $photoPath }}" class="w-full rounded" />
        </div>
    @endif

    @if ($videoPath)
        <div class="mt-4">
            <p>Video grabado:</p>
            <video src="{{ $videoPath }}" controls class="w-full rounded"></video>
        </div>
    @endif--}}
</div>
