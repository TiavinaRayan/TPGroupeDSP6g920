<?php
namespace App\Controllers;

use App\Models\CoopModel;
use Flight;

class CoopController
{
    public function interventions()
    {
        $m = new CoopModel(Flight::db());
        Flight::render('table', ['tables' => ['Interventions' => $m->interventions()]]);
    }

    public function activite()
    {
        $m = new CoopModel(Flight::db());
        $date = (string) Flight::request()->query->date;
        Flight::render('table', ['date' => $date, 'tables' => ['Activité par jour' => $m->activite($date),
            'Bénéfice par tracteur' => $m->beneficeTracteur(), 'Bénéfice par jour' => $m->beneficeJour()]]);
    }
}
