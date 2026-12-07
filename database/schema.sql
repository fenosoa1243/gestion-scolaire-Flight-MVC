PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS utilisateurs (
    id                  INTEGER PRIMARY KEY AUTOINCREMENT,
    nom                 TEXT NOT NULL,
    prenom              TEXT NOT NULL,
    email               TEXT NOT NULL UNIQUE,
    mot_de_passe_hash   TEXT NOT NULL,
    role                TEXT NOT NULL DEFAULT 'etudiant'
                        CHECK (role IN ('admin','enseignant','etudiant')),
    email_verifie_le    TEXT,
    cree_le             TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS jetons (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    utilisateur_id  INTEGER NOT NULL
                    REFERENCES utilisateurs(id) ON DELETE CASCADE,
    type            TEXT NOT NULL
                    CHECK (type IN ('verification_email','reinitialisation_mdp')),
    jeton_hash      TEXT NOT NULL,
    expire_le       TEXT NOT NULL,
    utilise_le      TEXT,
    cree_le         TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX IF NOT EXISTS idx_jetons_hash ON jetons (jeton_hash);

CREATE TABLE IF NOT EXISTS tentatives_connexion (
    id           INTEGER PRIMARY KEY AUTOINCREMENT,
    email        TEXT NOT NULL,
    adresse_ip   TEXT,
    reussie      INTEGER NOT NULL DEFAULT 0,
    tentee_le    TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX IF NOT EXISTS idx_tentatives_email_date
    ON tentatives_connexion (email, tentee_le);
