<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;


class NovaChamadaCriada implements ShouldBroadcast
{
    public $chamada;

    public function __construct($chamada)
    {
        $this->chamada = $chamada;
    }

    public function broadcastOn()
    {
        return new Channel('painel-midia');
    }

    public function broadcastWith()
    {
        return [
            'id' => $this->chamada->id,
            'crianca' => $this->chamada->checkin->crianca->nome,
            'responsavel' => $this->chamada->checkin->mae->nome ?? $this->chamada->checkin->pai->nome,
            'horario' => $this->chamada->created_at->format('H:i')
        ];
    }
}