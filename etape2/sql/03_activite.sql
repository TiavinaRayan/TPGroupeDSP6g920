SELECT j.jour, t.nom tracteur, c.nom chauffeur, SUM(p.surface_ha) hectares, SUM(i.recette) recette, SUM(i.gasoil) gasoil
FROM journee j JOIN tracteur t ON t.id=j.tracteur_id JOIN chauffeur c ON c.id=j.chauffeur_id
JOIN intervention i ON i.journee_id=j.id JOIN parcelle p ON p.id=i.parcelle_id
GROUP BY j.id ORDER BY j.jour, t.nom;

SELECT t.nom, COALESCE(SUM(i.recette-i.gasoil),0) benefice FROM tracteur t
LEFT JOIN journee j ON j.tracteur_id=t.id LEFT JOIN intervention i ON i.journee_id=j.id GROUP BY t.id;

SELECT j.jour, SUM(i.recette-i.gasoil) benefice FROM journee j JOIN intervention i ON i.journee_id=j.id GROUP BY j.jour;
