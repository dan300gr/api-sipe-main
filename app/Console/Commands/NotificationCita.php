<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Reportesalud;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use App\Mail\NotificationCitasmedicas;
use Illuminate\Notifications\Notification;
use App\Http\Resources\Reporte\ReportesaludResource;

class NotificationCita extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:notification-cita';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'se realiza cuando hay una cita en una hora';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        //
        // $usuarios = User::all();
        date_default_timezone_set("America/Mexico_City");
        // date_default_timezone_set("Etc/GMT-6");

        $reportes = ReporteSalud::all();

        foreach ($reportes as $reporte) {
            $resource = new ReportesaludResource($reporte);
            $datos = $resource->resolve();

            $fechaReporte = Carbon::parse($datos['fecha_inicial']);
            $ahora = Carbon::now();

            $usuarios = collect([]);

            $fin = $ahora->diffInMinutes($fechaReporte, false);
            if ($ahora->diffInMinutes($fechaReporte, false) == 60) {
                // Lógica para enviar correo
                // $this->info("Correo enviado para reporte ID: {$reporte->id}");
                $usuarios->push([
                    "usuario" => $datos['nameuser'],
                    "foto" => $datos['fotouser'],
                    "fecha" => $datos['fecha_inicial'],
                    "hora" => $datos['hora_inicial'],
                    "tipo_cita_salud" => $datos['nameuser'],
                    "email" => $datos['email'],

                ]);
            }


            // $this->info(print_r($usuario, true));
            // $this->line("Fecha reporte: " . $fechaReporte);
            // $this->line("Fecha sistema: " . $ahora);
            // $this->line("diferencia minutos: " . $fin);
        }

        // 
        // $usuario = [
        //     "usuario" => 'Jose Armando Cruz Juarez',
        //     "foto" => 'prueba',
        //     "fecha" => '23/05/2025 15:00',
        //     "hora" => '15:00',
        //     "tipo_cita_salud" => 'doctor',
        //     "email" => 'desarrolladorjr2@hworkplace.mx',

        // ];
        // 
        foreach ($usuarios as $key => $usuario) {
            $this->line("usuario: " . $usuario["email"]);

            Mail::to($usuario["email"])->send(new NotificationCitasmedicas($usuario));
        }

        // Mail::to($usuario['email'])->send(new NotificationCitasmedicas($usuario));
    }
}
