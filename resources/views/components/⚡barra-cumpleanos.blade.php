<?php

use Livewire\Component;

new class extends Component {
    // Aquí guardaremos los cumpleañeros
    public $birthdays = [];
    //simularemos los cumpleanos
    public $cumpleanos = [
        [
            'nombre' => 'Juan',
            'day' => '10',
            'month' => '07',
            'foto_perfil' => 'https://laravel.pixelstrap.com/cuba/assets/images/user/10.jpg',
        ],
        [
            'nombre' => 'Maria',
            'day' => '15',
            'month' => '07',
            'foto_perfil' => 'https://laravel.pixelstrap.com/cuba/assets/images/user/1.jpg',
        ],
        [
            'nombre' => 'Pedro',
            'day' => '20',
            'month' => '07',
            'foto_perfil' => 'https://laravel.pixelstrap.com/cuba/assets/images/user/3.jpg',
        ],
        [
            'nombre' => 'Pedro',
            'day' => '20',
            'month' => '07',
            'foto_perfil' => 'https://laravel.pixelstrap.com/cuba/assets/images/user/2.jpg',
        ],
        [
            'nombre' => 'Pedro',
            'day' => '20',
            'month' => '07',
            'foto_perfil' => 'https://laravel.pixelstrap.com/cuba/assets/images/user/4.jpg',
        ],
        [
            'nombre' => 'Pedro',
            'day' => '20',
            'month' => '07',
            'foto_perfil' => 'https://laravel.pixelstrap.com/cuba/assets/images/user/5.jpg',
        ],
        [
            'nombre' => 'Pedro',
            'day' => '20',
            'month' => '07',
            'foto_perfil' => 'https://laravel.pixelstrap.com/cuba/assets/images/user/5.jpg',
        ],
        [
            'nombre' => 'Pedro',
            'day' => '20',
            'month' => '07',
            'foto_perfil' => 'https://laravel.pixelstrap.com/cuba/assets/images/user/5.jpg',
        ],
        [
            'nombre' => 'Pedro',
            'day' => '20',
            'month' => '07',
            'foto_perfil' => 'https://laravel.pixelstrap.com/cuba/assets/images/user/5.jpg',
        ],
        [
            'nombre' => 'Pedro',
            'day' => '20',
            'month' => '07',
            'foto_perfil' => 'https://laravel.pixelstrap.com/cuba/assets/images/user/5.jpg',
        ],
        [
            'nombre' => 'Pedro',
            'day' => '20',
            'month' => '07',
            'foto_perfil' => 'https://laravel.pixelstrap.com/cuba/assets/images/user/5.jpg',
        ],
        [
            'nombre' => 'Juan',
            'day' => '10',
            'month' => '07',
            'foto_perfil' => 'https://laravel.pixelstrap.com/cuba/assets/images/user/10.jpg',
        ],
        [
            'nombre' => 'Juan',
            'day' => '10',
            'month' => '07',
            'foto_perfil' => 'https://laravel.pixelstrap.com/cuba/assets/images/user/10.jpg',
        ],
        [
            'nombre' => 'Juan',
            'day' => '10',
            'month' => '07',
            'foto_perfil' => 'https://laravel.pixelstrap.com/cuba/assets/images/user/10.jpg',
        ],
    ];
    public $cumpleaneros;

    public function mount()
    {
        // try {
        //     //$response = Http::get("http://127.0.0.1:8005/api/personal/cumpleanios");
        //     $this->cumpleaneros = Cache::remember('cumpleaneros_api', now()->addMinutes(10), function () {
        //         $response = Http::get('http://127.0.0.1:8005/api/personal/cumpleanios');
        //         return $response->successful() ? $response->json() : [];
        //     });
        // } catch (\Throwable $th) {
        //     $this->cumpleaneros = [];
        // }
    }
};
?>

<div>
    <div class="floating-bar" id="floating-bar">
        <div class="floating-bar-inner">
            @php
                $foto_perfil = 'https://laravel.pixelstrap.com/cuba/assets/images/user/5.jpg';
            @endphp
            @foreach ($this->cumpleaneros['cumpleaneros'] ?? [] as $cumpleanero)
                <button class="btn" data-tooltip="Inicio">
                    <div class="avatars">
                        <div class="avatar">
                            <img class="img-60 rounded-circle" src="{{ $foto_perfil }}" alt="#">
                            <div class="status bg-success"></div>
                        </div>
                    </div>
                </button>
            @endforeach

            <button class="btn" data-tooltip="Inicio">
                <div class="avatars">
                    <div class="avatar">
                        <img class="img-60 rounded-circle"
                            src="https://laravel.pixelstrap.com/cuba/assets/images/user/1.jpg" alt="#">
                        <div class="status bg-success"></div>
                    </div>
                </div>
            </button>
            <button class="btn" data-tooltip="Inicio">
                <div class="avatars">
                    <div class="avatar">
                        <img class="img-60 rounded-circle"
                            src="https://laravel.pixelstrap.com/cuba/assets/images/user/2.jpg" alt="#">
                        <div class="status bg-success"></div>
                    </div>
                </div>
            </button>
            <button class="btn" data-tooltip="Inicio">
                <div class="avatars">
                    <div class="avatar">
                        <img class="img-60 rounded-circle"
                            src="https://laravel.pixelstrap.com/cuba/assets/images/user/3.jpg" alt="#">
                        <div class="status bg-success"></div>
                    </div>
                </div>
            </button>
            <button class="btn" data-tooltip="Inicio">
                <div class="avatars">
                    <div class="avatar">
                        <img class="img-60 rounded-circle"
                            src="https://laravel.pixelstrap.com/cuba/assets/images/user/4.jpg" alt="#">
                        <div class="status bg-success"></div>
                    </div>
                </div>
            </button>
            {{--
            <pre>
                {{ print_r($this->cumpleaneros, true) }}
            </pre> --}}

            {{-- @foreach ($this->xd as $cumplean)
            <button class="btn" data-tooltip="Inicio">
                <div class="avatars">
                    <div class="avatar">
                        <img class="img-60 rounded-circle" src="{{ $cumplean['foto_perfil'] }}" alt="#">
                        <div class="status bg-success animation-ping"></div>
                    </div>
                </div>
            </button>
            @endforeach --}}

        </div>



        {{-- TITULO --}}
        <p class="floating-bar-title">CUMPLEAÑEROS DEL MES</p>
    </div>
</div>