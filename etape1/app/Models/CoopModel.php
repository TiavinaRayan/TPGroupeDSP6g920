<?php
namespace App\Models;

use PDO;

class CoopModel
{
    public function __construct(private PDO $db) {}

    public function interventions()
    {
        return $this->db->query("SELECT j.jour, i.debut, i.fin, i.recette, i.gasoil FROM journee j JOIN intervention i ON i.journee_id = j.id ORDER BY i.debut")->fetchAll();
    }
}
