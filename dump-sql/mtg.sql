CREATE DATABASE IF NOT EXISTS mtg
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;

USE mtg;

DROP TABLE IF EXISTS card;

CREATE TABLE card (
    id          CHAR(36)     NOT NULL,
    name        VARCHAR(255) NOT NULL,
    cost        VARCHAR(50)  NOT NULL,
    types       VARCHAR(255) NOT NULL,
    flavortext  TEXT         NULL,
    textbox     TEXT         NULL,
    rarity      VARCHAR(50)  NOT NULL,
    power       INT          NULL,
    toughness   INT          NULL,
    extension   VARCHAR(255) NOT NULL,
    illustrator VARCHAR(255) NOT NULL,
    urlImg      VARCHAR(500) NOT NULL,
    PRIMARY KEY (id)
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_general_ci;


INSERT INTO card (id, name, cost, types, flavortext, textbox, rarity, power, toughness, extension, illustrator, urlImg)
VALUES
('01a20cfa-8cbd-7646-aa6f-20800b5919f6', 'Elfes de Llanowar', '{G}', 'Créature — Elfe et druide',
 'Un murmure dans les bois, un éclair vert, puis plus rien.',
 '{T} : Ajoutez {G}.', 'Commune', 1, 1, 'Dominaria', 'Kev Walker',
 'https://cards.scryfall.io/display/front/b/1/b164bd6d-260c-4f02-affe-fc774d433ae8.webp?1791689302'),

('01a20cfd-dc7e-7fdd-abf4-0d7cf4a422c8', 'Foudre', '{R}', 'Éphémère',
 NULL,
 'La Foudre inflige 3 blessures à n''importe quelle cible.', 'Commune', NULL, NULL,
 'Magic 2010', 'Milivoj Ćeran',
 'https://cards.scryfall.io/display/front/1/f/1f93e813-516d-43c6-a2f3-4196c18620a5.webp?1785282934'),
 
 ('01a25483-a4b4-7ee2-9cfb-744fa3df2022', 'Lotus Noir', '{0}', 'Artifact',
 NULL,
 'Sacrifice this artifact: Add three mana of any one color.', 'Rare-Mythique', NULL, NULL,
 'Magic 2010', 'Chris Rahn',
 'https://cards.scryfall.io/display/front/b/d/bd8fa327-dd41-4737-8f19-2cf5eb1f7cdd.webp?1783939332');


 
CREATE TABLE extensions (
    id   INT          NOT NULL AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    code VARCHAR(50)  NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



INSERT INTO extensions (name, code) VALUES
    ('Alpha', 'lea'),
    ('Magic Origin', 'ori');

SELECT DISTINCT extension FROM card;

ALTER TABLE card DROP COLUMN extension;
ALTER TABLE card ADD extension_id;

ALTER TABLE card CHANGE extension extension_id INT;
ALTER TABLE card ADD CONSTRAINT fk_card_extension
    FOREIGN KEY (extension_id) REFERENCES extensions (id);