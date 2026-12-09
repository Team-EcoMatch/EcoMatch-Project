<?php

namespace App\Events;

use App\Models\Mensaje;
use App\Models\Solicitud;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MensajeEnviado implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Mensaje $mensaje,
        public Solicitud $solicitud
    ) {}

    public function broadcastOn(): array
    {
        $empresaReceptoraId = $this->solicitud->idEmpresaOrigen === $this->mensaje->idEmisora
            ? $this->solicitud->idEmpresaDestino
            : $this->solicitud->idEmpresaOrigen;
        return [
            new PrivateChannel('chat.' . $this->solicitud->idsolicitud),
            new PrivateChannel('empresa.' . $empresaReceptoraId),
        ];
    }

    public function broadcastWith(): array
    {
        return [
            'mensaje' => [
                'idmensajes' => $this->mensaje->idmensajes,
                'idsolicitud' => $this->solicitud->idsolicitud,
                'idEmisora' => $this->mensaje->idEmisora,
                'contenido' => $this->mensaje->contenido,
                'tipo' => $this->mensaje->tipo,
                'archivo_url' => $this->mensaje->archivo_url,
                'archivo_nombre' => $this->mensaje->archivo_nombre,
                'archivo_tamano' => $this->mensaje->archivo_tamano,
                'created_at' => $this->mensaje->created_at,
                'empresa_emisora' => $this->mensaje->empresaEmisora,
            ],
        ];
    }

    public function broadcastAs(): string
    {
        return 'mensaje.enviado';
    }
}
