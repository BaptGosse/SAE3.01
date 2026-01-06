# =============================================================================
# JEU DE DONNÉES MASSIF (DML) - PROJET VIK'AZIM 2026
# =============================================================================

USE MLRfini;

# -----------------------------------------------------------------------------
# 1. RÉFÉRENTIELS (Rôles et Types de course)
# -----------------------------------------------------------------------------
INSERT INTO VIK_ROLE (ROLE_ID, ROLE_NAME) VALUES (1, 'Administrateur'); [cite: 189]
INSERT INTO VIK_ROLE (ROLE_ID, ROLE_NAME) VALUES (2, 'Responsable Club'); [cite: 189]
INSERT INTO VIK_ROLE (ROLE_ID, ROLE_NAME) VALUES (3, 'Responsable Raid'); [cite: 189]
INSERT INTO VIK_ROLE (ROLE_ID, ROLE_NAME) VALUES (4, 'Responsable Course'); [cite: 189]
INSERT INTO VIK_ROLE (ROLE_ID, ROLE_NAME) VALUES (5, 'Coureur'); [cite: 189]

INSERT INTO VIK_RACE_TYPE (RACE_ID, RACE_LABEL) VALUES (1, 'Compétition'); [cite: 227]
INSERT INTO VIK_RACE_TYPE (RACE_ID, RACE_LABEL) VALUES (2, 'Rando/Loisirs'); [cite: 227]

# -----------------------------------------------------------------------------
# 2. UTILISATEURS (Managers, Organisateurs et Coureurs)
# -----------------------------------------------------------------------------
INSERT INTO VIK_USER VALUES ('USR001', 'pwd1', 'DORBEC', 'Pierre', '1985-05-15', 0601020304, 'p.dorbec@unicaen.fr', 'certif_001.pdf'); [cite: 140, 194]
INSERT INTO VIK_USER VALUES ('USR002', 'pwd2', 'JORT', 'Francoise', '1978-11-20', 0611223344, 'f.jort@vikazim.fr', NULL); [cite: 140, 194]
INSERT INTO VIK_USER VALUES ('USR003', 'pwd3', 'LECLERC', 'Thomas', '2000-01-10', 0788990011, 't.leclerc@mail.com', 'pps_t.pdf'); [cite: 194]
INSERT INTO VIK_USER VALUES ('USR004', 'pwd4', 'DUBOIS', 'Julie', '1995-03-25', 0655443322, 'j.dubois@mail.com', NULL); [cite: 194]
INSERT INTO VIK_USER VALUES ('USR005', 'pwd5', 'MARTIN', 'Lucas', '2012-06-12', 0612345678, 'l.martin@mail.com', 'certif_l.pdf'); [cite: 194]
INSERT INTO VIK_USER VALUES ('USR006', 'pwd6', 'BERNARD', 'Sophie', '1990-07-05', 0622334455, 's.bernard@mail.fr', NULL); [cite: 194]
INSERT INTO VIK_USER VALUES ('USR007', 'pwd7', 'PETIT', 'Antoine', '1982-12-12', 0633445566, 'a.petit@club-co.fr', 'certif_ant.pdf'); [cite: 194]
INSERT INTO VIK_USER VALUES ('USR008', 'pwd8', 'THOMAS', 'Emma', '2005-04-30', 0644556677, 'e.thomas@mail.com', 'pps_emma.pdf'); [cite: 194]
INSERT INTO VIK_USER VALUES ('USR009', 'pwd9', 'ROBERT', 'Nicolas', '1975-08-20', 0655667788, 'n.robert@club-co.fr', NULL); [cite: 194]
INSERT INTO VIK_USER VALUES ('USR010', 'pwd10', 'RICHARD', 'Chloé', '2014-02-14', 0666778899, 'c.richard@mail.com', 'certif_chloe.pdf'); [cite: 194]
INSERT INTO VIK_USER VALUES ('USR011', 'pwd11', 'DURAND', 'Maxime', '1998-11-03', 0677889900, 'm.durand@mail.com', NULL); [cite: 194]
INSERT INTO VIK_USER VALUES ('USR012', 'pwd12', 'MOREAU', 'Camille', '2002-01-25', 0688990011, 'c.moreau@mail.com', 'pps_cam.pdf'); [cite: 194]
INSERT INTO VIK_USER VALUES ('USR013', 'pwd13', 'SIMON', 'Hugo', '2008-09-18', 0699001122, 'h.simon@mail.com', 'certif_hugo.pdf'); [cite: 194]
INSERT INTO VIK_USER VALUES ('USR014', 'pwd14', 'LAURENT', 'Léa', '1988-03-14', 0611223355, 'l.laurent@mail.com', NULL); [cite: 194]
INSERT INTO VIK_USER VALUES ('USR015', 'pwd15', 'LEFEBVRE', 'Paul', '1993-06-30', 0622334466, 'p.lefebvre@mail.com', 'pps_paul.pdf'); [cite: 194]

# -----------------------------------------------------------------------------
# 3. ATTRIBUTION DES RÔLES (VIK_HAS)
# -----------------------------------------------------------------------------
INSERT INTO VIK_HAS VALUES (1, 'USR001'); # Pierre: Admin
INSERT INTO VIK_HAS VALUES (4, 'USR001'); # Pierre: Resp Course
INSERT INTO VIK_HAS VALUES (2, 'USR002'); # Francoise: Resp Club
INSERT INTO VIK_HAS VALUES (3, 'USR002'); # Francoise: Resp Raid
INSERT INTO VIK_HAS VALUES (2, 'USR007'); # Antoine: Resp Club (Caen Orientation)
INSERT INTO VIK_HAS VALUES (3, 'USR009'); # Nicolas: Resp Raid
INSERT INTO VIK_HAS VALUES (5, 'USR003'); # Coureurs par défaut...
INSERT INTO VIK_HAS VALUES (5, 'USR004');
INSERT INTO VIK_HAS VALUES (5, 'USR005');
INSERT INTO VIK_HAS VALUES (5, 'USR008');
INSERT INTO VIK_HAS VALUES (5, 'USR010');
INSERT INTO VIK_HAS VALUES (5, 'USR011');
INSERT INTO VIK_HAS VALUES (5, 'USR012');
INSERT INTO VIK_HAS VALUES (5, 'USR013');
INSERT INTO VIK_HAS VALUES (5, 'USR014');
INSERT INTO VIK_HAS VALUES (5, 'USR015');

# -----------------------------------------------------------------------------
# 4. CLUBS ET ADHÉSIONS (VIK_CLUB & VIK_MEMBER)
# -----------------------------------------------------------------------------
INSERT INTO VIK_CLUB VALUES (1, 'USR002', 'Vikazim CO', '15 Rue des Sports, Caen', 14000); [cite: 170, 209-212]
INSERT INTO VIK_CLUB VALUES (2, 'USR007', 'Caen Orientation', '2 Rue de la Paix, Caen', 14000); [cite: 209-212]

INSERT INTO VIK_MEMBER VALUES (1, 'USR002', 1400123456); [cite: 198]
INSERT INTO VIK_MEMBER VALUES (1, 'USR001', 1400987654); [cite: 198]
INSERT INTO VIK_MEMBER VALUES (1, 'USR003', 1400112233); [cite: 198]
INSERT INTO VIK_MEMBER VALUES (1, 'USR004', 1400445566); [cite: 198]
INSERT INTO VIK_MEMBER VALUES (2, 'USR007', 1422889900); [cite: 198]
INSERT INTO VIK_MEMBER VALUES (2, 'USR009', 1422776655); [cite: 198]

# -----------------------------------------------------------------------------
# 5. RAIDS (VIK_RAID)
# -----------------------------------------------------------------------------
INSERT INTO VIK_RAID VALUES (10, 'USR002', 1, 'Raid Normand 2026', '2025-12-01 08:00', '2026-03-01 23:59', '2026-03-20 08:00', '2026-03-21 18:00', 'contact@vikazim.fr', 'www.vikazim.fr', 'Forêt de Grimbosq', 'raid10.png'); [cite: 215-224]
INSERT INTO VIK_RAID VALUES (20, 'USR009', 2, 'Suisse Normande Raid', '2026-01-15 09:00', '2026-05-01 18:00', '2026-05-15 07:00', '2026-05-17 20:00', 'contact@caen-orientation.fr', NULL, 'Clécy', 'raid20.jpg'); [cite: 215-224]

# -----------------------------------------------------------------------------
# 6. COURSES (VIK_RACE)
# -----------------------------------------------------------------------------
# Course 101 (Expert): A=12, B=16, C=18
INSERT INTO VIK_RACE VALUES (101, 10, 1, 'USR001', 'Expert Orientation', '2026-03-20 09:00', '2026-03-20 15:00', 10, 50, 'Expert', 5.00, 'Grimbosq Sud', 1, 12, 16, 18, 5, 25, 3, 12.00); [cite: 227-231]
# Course 102 (Sprint): Rando, Pas de repas
INSERT INTO VIK_RACE VALUES (102, 10, 2, 'USR001', 'Sprint Découverte', '2026-03-21 10:00', '2026-03-21 12:00', 5, 100, 'Facile', 2.00, 'Grimbosq Centre', 0, 8, 12, 18, 1, 50, 2, NULL); [cite: 227-231]
# Course 201 (Longue): A=16, B=18, C=21
INSERT INTO VIK_RACE VALUES (201, 20, 1, 'USR007', 'Raid Clécy Intense', '2026-05-16 08:00', '2026-05-16 20:00', 20, 60, 'Élevée', 10.00, 'Viaduc de Clécy', 1, 16, 18, 21, 2, 30, 4, 15.00); [cite: 227-231]

# -----------------------------------------------------------------------------
# 7. CATÉGORIES DE PRIX (VIK_PRICE_CATEGORIE)
# -----------------------------------------------------------------------------
INSERT INTO VIK_PRICE_CATEGORIE VALUES (1, 101, 15, 12, 17); [cite: 227]
INSERT INTO VIK_PRICE_CATEGORIE VALUES (2, 101, 25, 18, 99); [cite: 227]
INSERT INTO VIK_PRICE_CATEGORIE VALUES (3, 102, 10, 8, 99); [cite: 227]
INSERT INTO VIK_PRICE_CATEGORIE VALUES (4, 201, 40, 16, 20); [cite: 227]
INSERT INTO VIK_PRICE_CATEGORIE VALUES (5, 201, 60, 21, 99); [cite: 227]

# -----------------------------------------------------------------------------
# 8. ÉQUIPES (VIK_TEAM)
# -----------------------------------------------------------------------------
INSERT INTO VIK_TEAM VALUES (501, 101, 'USR003', 'Team Vikings', 'team1.png', 101, 0.00, NULL, NULL); [cite: 203-205, 236]
INSERT INTO VIK_TEAM VALUES (502, 101, 'USR006', 'Les Gazelles', NULL, 102, 30.00, NULL, NULL); [cite: 203-205, 236]
INSERT INTO VIK_TEAM VALUES (503, 102, 'USR011', 'Solo Maxime', NULL, 201, 10.00, 75, 120); [cite: 203-205, 236]
INSERT INTO VIK_TEAM VALUES (504, 201, 'USR014', 'Raid Masters', 'team4.jpg', 301, 0.00, NULL, NULL); [cite: 203-205, 236]
INSERT INTO VIK_TEAM VALUES (505, 101, 'USR012', 'Duo Mixte', NULL, 103, 50.00, 185, 250); [cite: 203-205, 236]

# -----------------------------------------------------------------------------
# 9. PARTICIPATIONS (VIK_PARTICIPATES_IN)
# -----------------------------------------------------------------------------
INSERT INTO VIK_PARTICIPATES_IN VALUES (501, 'USR003'); [cite: 204]
INSERT INTO VIK_PARTICIPATES_IN VALUES (501, 'USR004'); [cite: 204]
INSERT INTO VIK_PARTICIPATES_IN VALUES (502, 'USR006'); [cite: 204]
INSERT INTO VIK_PARTICIPATES_IN VALUES (502, 'USR008'); [cite: 204]
INSERT INTO VIK_PARTICIPATES_IN VALUES (503, 'USR011'); [cite: 204]
INSERT INTO VIK_PARTICIPATES_IN VALUES (504, 'USR014'); [cite: 204]
INSERT INTO VIK_PARTICIPATES_IN VALUES (504, 'USR015'); [cite: 204]
INSERT INTO VIK_PARTICIPATES_IN VALUES (504, 'USR007'); [cite: 204]
INSERT INTO VIK_PARTICIPATES_IN VALUES (505, 'USR012'); [cite: 204]
INSERT INTO VIK_PARTICIPATES_IN VALUES (505, 'USR013'); [cite: 204]

COMMIT;
