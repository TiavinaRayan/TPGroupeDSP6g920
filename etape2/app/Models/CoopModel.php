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

    public function activite($date)
    {
        $st = $this->db->prepare("SELECT j.jour, t.nom AS tracteur, c.nom AS chauffeur, SUM(p.surface_ha) AS hectares,
            SUM(i.recette) AS recette, SUM(i.gasoil) AS gasoil
            FROM journee j JOIN intervention i ON i.journee_id = j.id JOIN parcelle p ON p.id = i.parcelle_id
            JOIN tracteur t ON t.id = j.tracteur_id JOIN chauffeur c ON c.id = j.chauffeur_id
            WHERE ? = '' OR j.jour = ? GROUP BY j.id ORDER BY j.jour");
        $st->execute([$date, $date]);
        return $st->fetchAll();
    }

    public function beneficeTracteur()
    {
        return $this->db->query("SELECT t.nom AS tracteur, SUM(i.recette - i.gasoil) AS benefice FROM journee j JOIN intervention i ON i.journee_id = j.id JOIN tracteur t ON t.id = j.tracteur_id GROUP BY t.id")->fetchAll();
    }

    public function beneficeJour()
    {
        return $this->db->query("SELECT j.jour, SUM(i.recette - i.gasoil) AS benefice FROM journee j JOIN intervention i ON i.journee_id = j.id GROUP BY j.jour")->fetchAll();
    }
}
