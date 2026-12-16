CREATE TABLE tracteur(
  id NUMBER PRIMARY KEY, 
  nom VARCHAR NOT NULL, 
  recette_min NUMBER NOT NULL
);

CREATE TABLE chauffeur(
  id NUMBER PRIMARY KEY, 
  nom VARCHAR NOT NULL
);

CREATE TABLE parcelle(
  id NUMBER PRIMARY KEY, 
  nom VARCHAR NOT NULL, 
  client VARCHAR NOT NULL, 
  surface_ha REAL NOT NULL
);

CREATE TABLE journee(
  id NUMBER PRIMARY KEY, 
  jour VARCHAR NOT NULL,
  tracteur_id NUMBER NOT NULL REFERENCES tracteur, chauffeur_id NUMBER NOT NULL REFERENCES chauffeur,
  recette_min NUMBER NOT NULL, 
  UNIQUE(jour,tracteur_id), 
  UNIQUE(jour,chauffeur_id)
);

CREATE TABLE intervention(
  id NUMBER PRIMARY KEY, 
  journee_id NUMBER NOT NULL REFERENCES journee,
  parcelle_id NUMBER NOT NULL REFERENCES parcelle, debut VARCHAR NOT NULL, fin VARCHAR NOT NULL,
  recette NUMBER NOT NULL, 
  gasoil NUMBER NOT NULL
);

CREATE TABLE panne(
  id NUMBER PRIMARY KEY, 
  tracteur_id NUMBER NOT NULL REFERENCES tracteur,
  date_debut VARCHAR NOT NULL, 
  date_fin VARCHAR);

CREATE TABLE taux(
  date_effet VARCHAR PRIMARY KEY, 
  haut REAL NOT NULL, 
  bas REAL NOT NULL
);
