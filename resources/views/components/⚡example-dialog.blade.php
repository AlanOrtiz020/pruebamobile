<?php

use Livewire\Component;
use App\Support\MobileDialog;
//use Native\Mobile\Attributes\OnNative;
use Native\Mobile\Events\Alert\ButtonPressed;

new class extends Component
{
    public function mostrarDialogo()
    {
        MobileDialog::confirm(
            'Confirmar acción',
            '¿Deseas continuar?',
            ['Cancelar', 'Aceptar'],
            'dialogo-ejemplo'
        );
    }

    #[OnNative(ButtonPressed::class)]
    public function onDialogButton($index, $label, $id)
    {
        if ($id !== 'dialogo-ejemplo') {
            return;
        }

        if ($label === 'Aceptar') {
            MobileDialog::toast('Aceptaste la acción 👍');
        }

        if ($label === 'Cancelar') {
            MobileDialog::toast('Acción cancelada');
        }
    }
};
?>

<div>
    {{-- Live as if you were to die tomorrow. Learn as if you were to live forever. - Mahatma Gandhi --}}
    <div class="p-4">
    <button
        wire:click="mostrarDialogo"
        class="px-4 py-2 bg-blue-600 text-white rounded"
    >
        Mostrar diálogo
    </button>
</div>

</div>
