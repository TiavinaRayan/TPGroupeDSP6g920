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
}
