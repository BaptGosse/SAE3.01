# =============================================================================
# SCRIPT D'INSERTION MASSIF - PROJET VIK'AZIM 2026
# =============================================================================


# -----------------------------------------------------------------------------
# 1. RÉFÉRENTIELS (Rôles et Types de course)
# -----------------------------------------------------------------------------
INSERT INTO VIK_ROLE (ROLE_ID, ROLE_NAME) VALUES (1, 'Administrateur'), (2, 'Responsable Club'), (3, 'Responsable Raid'), (4, 'Responsable Course'), (5, 'Coureur');
INSERT INTO VIK_RACE_TYPE (RACE_ID, RACE_LABEL) VALUES (1, 'Compétition'), (2, 'Rando/Loisirs');

# -----------------------------------------------------------------------------
# 2. UTILISATEURS (30 profils variés)
# -----------------------------------------------------------------------------
INSERT INTO VIK_USER VALUES
('USR001', 'pass1', 'DORBEC', 'Pierre', '1985-05-15', '0601020304', 'p.dorbec@unicaen.fr', 'certif_001.pdf'),
('USR002', 'pass2', 'JORT', 'Francoise', '1978-11-20', '0611223344', 'f.jort@vikazim.fr', NULL),
('USR003', 'pass3', 'LECLERC', 'Thomas', '2000-01-10', '0788990011', 't.leclerc@mail.com', 'pps_t.pdf'),
('USR004', 'pass4', 'DUBOIS', 'Julie', '1995-03-25', '0655443322', 'j.dubois@mail.com', NULL),
('USR005', 'pass5', 'MARTIN', 'Lucas', '2012-06-12', '0612345678', 'l.martin@mail.com', 'certif_l.pdf'),
('USR006', 'pass6', 'BERNARD', 'Sophie', '1990-07-05', '0622334455', 's.bernard@mail.fr', NULL),
('USR007', 'pass7', 'PETIT', 'Antoine', '1982-12-12', '0633445566', 'a.petit@club.fr', 'cert_ant.pdf'),
('USR008', 'pass8', 'THOMAS', 'Emma', '2005-04-30', '0644556677', 'e.thomas@mail.com', 'pps_emma.pdf'),
('USR009', 'pass9', 'ROBERT', 'Nicolas', '1975-08-20', '0655667788', 'n.robert@club.fr', NULL),
('USR010', 'pass10', 'RICHARD', 'Chloé', '2014-02-14', '0666778899', 'c.richard@mail.com', 'cert_chlo.pdf'),
('USR011', 'pass11', 'DURAND', 'Maxime', '1998-11-03', '0677889900', 'm.durand@mail.com', NULL),
('USR012', 'pass12', 'MOREAU', 'Camille', '2002-01-25', '0688990011', 'c.moreau@mail.com', 'pps_cam.pdf'),
('USR013', 'pass13', 'SIMON', 'Hugo', '2008-09-18', '0699001122', 'h.simon@mail.com', 'cert_hugo.pdf'),
('USR014', 'pass14', 'LAURENT', 'Léa', '1988-03-14', '0611223355', 'l.laurent@mail.com', NULL),
('USR015', 'pass15', 'LEFEBVRE', 'Paul', '1993-06-30', '0622334466', 'p.lefebvre@mail.com', 'pps_paul.pdf'),
('USR016', 'pass16', 'GARCIA', 'Elena', '1980-09-10', '0600112233', 'e.garcia@mail.com', NULL),
('USR017', 'pass17', 'ROUX', 'Damien', '1987-12-05', '0611224455', 'd.roux@club.fr', 'cert_dam.pdf'),
('USR018', 'pass18', 'MORIN', 'Alice', '2001-04-20', '0622335566', 'a.morin@mail.com', NULL),
('USR019', 'pass19', 'FOURNIER', 'Théo', '2003-11-12', '0633446677', 't.fournier@mail.com', 'pps_theo.pdf'),
('USR020', 'pass20', 'BONNET', 'Manon', '2013-05-30', '0644557788', 'm.bonnet@mail.com', 'cert_man.pdf'),
('USR021', 'pass21', 'MULLER', 'Jean', '1970-02-28', '0655668899', 'j.muller@mail.fr', NULL),
('USR022', 'pass22', 'LEFEVRE', 'Clara', '1996-08-15', '0666779900', 'c.lefevre@mail.com', 'pps_clara.pdf'),
('USR023', 'pass23', 'ANDRE', 'Louis', '1999-01-05', '0677880011', 'l.andre@mail.com', NULL),
('USR024', 'pass24', 'GUERIN', 'Inès', '2006-10-22', '0688991122', 'i.guerin@mail.com', 'cert_ines.pdf'),
('USR025', 'pass25', 'BOYER', 'Kevin', '1992-07-14', '0699002233', 'k.boyer@mail.com', NULL),
('USR026', 'pass26', 'LOPEZ', 'Maria', '1984-03-18', '0600113344', 'm.lopez@mail.com', 'pps_maria.pdf'),
('USR027', 'pass27', 'MARCHAND', 'Axel', '1991-11-25', '0611224466', 'a.marchand@mail.com', NULL),
('USR028', 'pass28', 'SCHMITT', 'Eva', '2004-06-08', '0622335577', 'e.schmitt@mail.com', 'cert_eva.pdf'),
('USR029', 'pass29', 'VARGAS', 'Diego', '1989-02-14', '0633446688', 'd.vargas@mail.com', NULL),
('USR030', 'pass30', 'FERRER', 'Sofia', '2015-08-12', '0644557799', 's.ferrer@mail.com', 'cert_sof.pdf');

# -----------------------------------------------------------------------------
# 3. ATTRIBUTION DES RÔLES ET CLUBS
# -----------------------------------------------------------------------------
INSERT INTO VIK_HAS (ROLE_ID, USER_ID) VALUES (1, 'USR001'), (4, 'USR001'), (2, 'USR002'), (3, 'USR002'), (2, 'USR007'), (3, 'USR009'), (4, 'USR017');
INSERT INTO VIK_CLUB VALUES (1, 'USR002', 'Vikazim CO', '15 Rue Sports, Caen', 14000), (2, 'USR007', 'Caen Orient', '2 Rue Paix, Caen', 14000), (3, 'USR021', 'Bayeux Raid', '1 Rue Mer, Bayeux', 14400);
INSERT INTO VIK_MEMBER VALUES (1, 'USR001', 140001), (1, 'USR002', 140002), (1, 'USR003', 140003), (2, 'USR007', 140007), (3, 'USR021', 140021);

# -----------------------------------------------------------------------------
# 4. RAIDS ET COURSES (Données métier respectant les PDF)
# -----------------------------------------------------------------------------
INSERT INTO VIK_RAID VALUES
(10, 'USR002', 1, 'Raid Normand 2026', '2025-12-01 08:00', '2026-03-01 23:59', '2026-03-20 08:00', '2026-03-21 18:00', 'contact@vikazim.fr', 'www.vik.fr', 'Grimbosq', 'raid1.png'),
(20, 'USR009', 2, 'Raid de Clécy', '2026-01-15 09:00', '2026-05-01 18:00', '2026-05-15 07:00', '2026-05-17 20:00', 'contact@caen.fr', NULL, 'Clécy', 'raid2.jpg'),
(30, 'USR021', 3, 'Bayeux Medieval Raid', '2026-06-01 08:00', '2026-08-30 20:00', '2026-09-10 09:00', '2026-09-11 17:00', 'bayeux@raid.fr', 'www.bayeux.fr', 'Bayeux', 'raid3.png');

INSERT INTO VIK_RACE VALUES
(101, 10, 1, 'USR001', 'Expert Orientation', '2026-03-20 09:00', '2026-03-20 15:00', 10, 50, 'Expert', 5.00, 'Grimbosq Sud', 1, 12, 16, 18, 5, 25, 3, 12.00),
(102, 10, 2, 'USR001', 'Découverte Famille', '2026-03-21 10:00', '2026-03-21 13:00', 5, 100, 'Facile', 2.00, 'Grimbosq Nord', 0, 8, 12, 18, 2, 50, 4, 10.00),
(201, 20, 1, 'USR007', 'Clécy Vertical', '2026-05-16 08:00', '2026-05-16 18:00', 15, 60, 'Difficile', 10.00, 'Viaduc', 1, 16, 18, 21, 2, 30, 2, 15.00),
(301, 30, 1, 'USR017', 'Bayeux Night Run', '2026-09-10 21:00', '2026-09-10 23:30', 20, 150, 'Moyen', 5.00, 'Cathédrale', 1, 15, 18, 18, 1, 75, 2, NULL);

# -----------------------------------------------------------------------------
# 5. TARIFS ET ÉQUIPES
# -----------------------------------------------------------------------------
INSERT INTO VIK_PRICE_CATEGORIE VALUES (1, 101, 15, 12, 17), (2, 101, 25, 18, 99), (3, 201, 40, 16, 99), (4, 301, 20, 15, 99);

INSERT INTO VIK_TEAM VALUES
(501, 101, 'USR003', 'Team Vikings', NULL, 101, 0.00, NULL, NULL),
(502, 101, 'USR006', 'Gazelles de Caen', NULL, 102, 30.00, NULL, NULL),
(503, 102, 'USR010', 'Famille Richard', NULL, 201, 20.00, 120, 45),
(504, 201, 'USR014', 'Raid Masters', NULL, 301, 0.00, NULL, NULL),
(505, 301, 'USR025', 'Bayeux Runners', NULL, 401, 40.00, 85, 12);

# -----------------------------------------------------------------------------
# 6. PARTICIPATIONS FINALES
# -----------------------------------------------------------------------------
INSERT INTO VIK_PARTICIPATES_IN VALUES (501, 'USR003'), (501, 'USR004'), (501, 'USR005'), (502, 'USR006'), (502, 'USR008'), (503, 'USR010'), (503, 'USR013'), (504, 'USR014'), (504, 'USR015'), (505, 'USR025'), (505, 'USR022');


# =============================================================
# SCÉNARIO DE TEST : CONFLIT D'HORAIRES (CHEVAUCHEMENT)
# =============================================================


# 1. Création d'un nouvel utilisateur "testeur"
INSERT INTO VIK_USER (USER_ID, USER_PASSWORD, USER_NAME, USER_FIRSTNAME, USER_BIRTH_DATE, USER_PHONE, USER_EMAIL)
VALUES ('USR_TEST', 'test', 'MARCONFLIT', 'Jean', '1995-01-01', '0600000000', 'test@conflit.fr');

# 2. Création de deux courses qui se chevauchent le même jour
# Course A : 08:00 -> 11:00
INSERT INTO VIK_RACE (RACE_ID, RAID_ID, RACE_ID_VIK_ALLOCATE, USER_ID, RACE_NAME, RACE_START, RACE_END, RACE_MIN_PARTICIPANT, RACE_MAX_PARTICIPANT, RACE_DIFFICULTY, RACE_LICPRICE, RACE_ADDRESS, RACE_PUCE, RACE_MIN_AGE, RACE_LIMIT_AGE, RACE_MAJOR_AGE)
VALUES (901, 10, 1, 'USR001', 'Course Matin', '2026-03-20 08:00:00', '2026-03-20 11:00:00', 5, 50, 'Moyen', 5.00, 'Zone A', 1, 18, 18, 18);

# Course B : 10:00 -> 13:00 (Chevauchement de 10h à 11h)
INSERT INTO VIK_RACE (RACE_ID, RAID_ID, RACE_ID_VIK_ALLOCATE, USER_ID, RACE_NAME, RACE_START, RACE_END, RACE_MIN_PARTICIPANT, RACE_MAX_PARTICIPANT, RACE_DIFFICULTY, RACE_LICPRICE, RACE_ADDRESS, RACE_PUCE, RACE_MIN_AGE, RACE_LIMIT_AGE, RACE_MAJOR_AGE)
VALUES (902, 10, 1, 'USR001', 'Course Midi', '2026-03-20 10:00:00', '2026-03-20 13:00:00', 5, 50, 'Moyen', 5.00, 'Zone B', 1, 18, 18, 18);

# 3. Création des deux équipes (une par course)
INSERT INTO VIK_TEAM (TEAM_ID, RACE_ID, USER_ID, TEAM_NAME, TEAM_BIB_NUMBER, TEAM_HAS_PAID)
VALUES (991, 901, 'USR_TEST', 'Équipe Matin', 901, 0);

INSERT INTO VIK_TEAM (TEAM_ID, RACE_ID, USER_ID, TEAM_NAME, TEAM_BIB_NUMBER, TEAM_HAS_PAID)
VALUES (992, 902, 'USR_TEST', 'Équipe Midi', 902, 0);

# 4. Inscription du même utilisateur dans les deux équipes
INSERT INTO VIK_PARTICIPATES_IN (TEAM_ID, USER_ID) VALUES (991, 'USR_TEST');
INSERT INTO VIK_PARTICIPATES_IN (TEAM_ID, USER_ID) VALUES (992, 'USR_TEST');

COMMIT;
