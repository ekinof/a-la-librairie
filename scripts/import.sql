-- Données de « À la French », extraites des transcripts de docs/transcripts/.
-- La saison 1 va du 2025-12-10 au 2026-07-28, la saison 2 reprend le 2026-09-15.
-- Le script attend une base vide (après les migrations) : il ne gère pas les doublons.

BEGIN;

-- Podcast et animateurs
INSERT INTO podcasts (id, name, youtube_url, created_at, updated_at)
VALUES (uuidv7(), 'À la French', 'https://www.youtube.com/@alafrench', now(), now());

INSERT INTO speakers (id, first_name, last_name, role, handle, created_at, updated_at) VALUES
    (uuidv7(), 'Jean-Baptiste', 'Kempf', 'owner', '@jbkempf', now(), now()),
    (uuidv7(), 'Mehdi', 'Medjaoui', 'owner', '@medjawii', now(), now()),
    (uuidv7(), 'Steeve', 'Morin', 'owner', '@steeve', now(), now());

-- ============================================================================
-- SAISON 1
-- ============================================================================

-- S01E01 · 2025-12-10 · Pourquoi Google is so back? OpenAI en Code Rouge🚨?
INSERT INTO episodes (id, podcast_id, title, short_title, slug, youtube_url, date, location, created_at, updated_at)
SELECT uuidv7(), id, 'Pourquoi Google is so back? OpenAI en Code Rouge🚨?', 'S01E01', 'pourquoi-google-is-so-back-openai-en-code-rouge', 'https://www.youtube.com/watch?v=IoWJFSSDrik', '2025-12-10', 'Néon Noir', now(), now()
FROM podcasts WHERE name = 'À la French';
INSERT INTO episode_speakers (episode_id, speaker_id)
SELECT e.id, s.id FROM episodes e CROSS JOIN speakers s WHERE e.slug = 'pourquoi-google-is-so-back-openai-en-code-rouge' AND (s.role = 'owner');

-- S01E02 · 2025-12-19 · Cloud, Avions, Hôpitaux, Voitures, IA...on vous dit tout! Le monde en PLS à cause du Code 🪲?
INSERT INTO episodes (id, podcast_id, title, short_title, slug, youtube_url, date, location, created_at, updated_at)
SELECT uuidv7(), id, 'Cloud, Avions, Hôpitaux, Voitures, IA...on vous dit tout! Le monde en PLS à cause du Code 🪲?', 'S01E02', 'le-monde-en-pls-a-cause-du-code', 'https://www.youtube.com/watch?v=J9CWp5AQz5E', '2025-12-19', 'Néon Noir', now(), now()
FROM podcasts WHERE name = 'À la French';
INSERT INTO episode_speakers (episode_id, speaker_id)
SELECT e.id, s.id FROM episodes e CROSS JOIN speakers s WHERE e.slug = 'le-monde-en-pls-a-cause-du-code' AND (s.role = 'owner');
-- Livre « L'Âge de l'accès » : Cité par Mehdi sur l'économie de l'abonnement (le transcript dit 2002, le livre date de 2000).
INSERT INTO books (id, title, author, isbn, created_at, updated_at) VALUES
    (uuidv7(), 'L''Âge de l''accès', 'Jeremy Rifkin', '9782707132901', now(), now());
INSERT INTO episode_books (episode_id, book_id)
SELECT e.id, b.id FROM episodes e CROSS JOIN books b WHERE e.slug = 'le-monde-en-pls-a-cause-du-code' AND b.title IN ('L''Âge de l''accès');

-- S01E03 · 2026-01-06 · 💎 9 projets Open Source à ne surtout pas manquer !
INSERT INTO episodes (id, podcast_id, title, short_title, slug, youtube_url, date, location, created_at, updated_at)
SELECT uuidv7(), id, '💎 9 projets Open Source à ne surtout pas manquer !', 'S01E03', '9-projets-open-source-a-ne-surtout-pas-manquer', 'https://www.youtube.com/watch?v=e4JtdKbZJTg', '2026-01-06', 'Néon Noir', now(), now()
FROM podcasts WHERE name = 'À la French';
INSERT INTO episode_speakers (episode_id, speaker_id)
SELECT e.id, s.id FROM episodes e CROSS JOIN speakers s WHERE e.slug = '9-projets-open-source-a-ne-surtout-pas-manquer' AND (s.role = 'owner');
-- Livre « Continuous API Management » : Les livres de Mehdi chez O'Reilly, indexés par Anthropic.
INSERT INTO books (id, title, author, isbn, created_at, updated_at) VALUES
    (uuidv7(), 'Continuous API Management', 'Mehdi Medjaoui, Erik Wilde, Ronnie Mitra, Mike Amundsen', '9781492043553', now(), now()),
    (uuidv7(), 'Continuous API Management, 2nd Edition', 'Mehdi Medjaoui, Erik Wilde, Ronnie Mitra, Mike Amundsen', '9781098103521', now(), now());
INSERT INTO episode_books (episode_id, book_id)
SELECT e.id, b.id FROM episodes e CROSS JOIN books b WHERE e.slug = '9-projets-open-source-a-ne-surtout-pas-manquer' AND b.title IN ('Continuous API Management', 'Continuous API Management, 2nd Edition');

-- S01E04 · 2026-01-13 · On a testé le futur de l'IA Vocale avec Neil Zeghidour
INSERT INTO episodes (id, podcast_id, title, short_title, slug, youtube_url, date, location, created_at, updated_at)
SELECT uuidv7(), id, 'On a testé le futur de l''IA Vocale avec Neil Zeghidour', 'S01E04', 'on-a-teste-le-futur-de-l-ia-vocale-avec-neil-zeghidour', 'https://www.youtube.com/watch?v=E5c6gpNI2rY', '2026-01-13', 'Néon Noir', now(), now()
FROM podcasts WHERE name = 'À la French';
INSERT INTO speakers (id, first_name, last_name, role, handle, created_at, updated_at) VALUES
    (uuidv7(), 'Neil', 'Zeghidour', 'guest', NULL, now(), now());
INSERT INTO episode_speakers (episode_id, speaker_id)
SELECT e.id, s.id FROM episodes e CROSS JOIN speakers s WHERE e.slug = 'on-a-teste-le-futur-de-l-ia-vocale-avec-neil-zeghidour' AND (s.role = 'owner' OR (s.first_name, s.last_name) IN (('Neil', 'Zeghidour')));
-- Livre « Les Furtifs » : Alain Damasio et la place de la voix dans son roman.
INSERT INTO books (id, title, author, isbn, created_at, updated_at) VALUES
    (uuidv7(), 'Les Furtifs', 'Alain Damasio', '9782072847929', now(), now());
INSERT INTO episode_books (episode_id, book_id)
SELECT e.id, b.id FROM episodes e CROSS JOIN books b WHERE e.slug = 'on-a-teste-le-futur-de-l-ia-vocale-avec-neil-zeghidour' AND b.title IN ('Les Furtifs');

-- S01E05 · 2026-01-20 · Nos 7 Prédictions pour 2026 : IA, Energie, Hardware, Financement, Talents!
INSERT INTO episodes (id, podcast_id, title, short_title, slug, youtube_url, date, location, created_at, updated_at)
SELECT uuidv7(), id, 'Nos 7 Prédictions pour 2026 : IA, Energie, Hardware, Financement, Talents!', 'S01E05', 'nos-7-predictions-pour-2026', 'https://www.youtube.com/watch?v=cM7CGDEx0E0', '2026-01-20', 'Néon Noir', now(), now()
FROM podcasts WHERE name = 'À la French';
INSERT INTO episode_speakers (episode_id, speaker_id)
SELECT e.id, s.id FROM episodes e CROSS JOIN speakers s WHERE e.slug = 'nos-7-predictions-pour-2026' AND (s.role = 'owner');

-- S01E06 · 2026-01-27 · Vibecoding: Ce que l'IA change VRAIMENT pour les Développeurs
INSERT INTO episodes (id, podcast_id, title, short_title, slug, youtube_url, date, location, created_at, updated_at)
SELECT uuidv7(), id, 'Vibecoding: Ce que l''IA change VRAIMENT pour les Développeurs', 'S01E06', 'vibecoding-ce-que-l-ia-change-vraiment-pour-les-developpeurs', 'https://www.youtube.com/watch?v=25MwBEWxQG0', '2026-01-27', 'Néon Noir', now(), now()
FROM podcasts WHERE name = 'À la French';
INSERT INTO episode_speakers (episode_id, speaker_id)
SELECT e.id, s.id FROM episodes e CROSS JOIN speakers s WHERE e.slug = 'vibecoding-ce-que-l-ia-change-vraiment-pour-les-developpeurs' AND (s.role = 'owner');

-- S01E07 · 2026-02-03 · Les agents IA colonisent le WEB !
INSERT INTO episodes (id, podcast_id, title, short_title, slug, youtube_url, date, location, created_at, updated_at)
SELECT uuidv7(), id, 'Les agents IA colonisent le WEB !', 'S01E07', 'les-agents-ia-colonisent-le-web', 'https://www.youtube.com/watch?v=G1o7sOOBHLM', '2026-02-03', 'Néon Noir', now(), now()
FROM podcasts WHERE name = 'À la French';
INSERT INTO episode_speakers (episode_id, speaker_id)
SELECT e.id, s.id FROM episodes e CROSS JOIN speakers s WHERE e.slug = 'les-agents-ia-colonisent-le-web' AND (s.role = 'owner');
-- Livre « Chromophobia » : « Super livre » sur la disparition des couleurs.
-- Livre « The Long Tail » : Chris Anderson et la loi de puissance du web (le transcript dit 2004, le livre date de 2006).
INSERT INTO books (id, title, author, isbn, created_at, updated_at) VALUES
    (uuidv7(), 'Chromophobia', 'David Batchelor', '9781861890740', now(), now()),
    (uuidv7(), 'The Long Tail', 'Chris Anderson', '9781401309664', now(), now());
INSERT INTO episode_books (episode_id, book_id)
SELECT e.id, b.id FROM episodes e CROSS JOIN books b WHERE e.slug = 'les-agents-ia-colonisent-le-web' AND b.title IN ('Chromophobia', 'The Long Tail');

-- S01E08 · 2026-02-10 · Start-ups : Quand les TECHs prennent le pouvoir!
INSERT INTO episodes (id, podcast_id, title, short_title, slug, youtube_url, date, location, created_at, updated_at)
SELECT uuidv7(), id, 'Start-ups : Quand les TECHs prennent le pouvoir!', 'S01E08', 'start-ups-quand-les-techs-prennent-le-pouvoir', 'https://www.youtube.com/watch?v=R8FhDo9zmN4', '2026-02-10', 'Néon Noir', now(), now()
FROM podcasts WHERE name = 'À la French';
INSERT INTO episode_speakers (episode_id, speaker_id)
SELECT e.id, s.id FROM episodes e CROSS JOIN speakers s WHERE e.slug = 'start-ups-quand-les-techs-prennent-le-pouvoir' AND (s.role = 'owner');

-- S01E09 · 2026-02-17 · Comprendre les SLM (Small Model Language) avec Anastasia Stasenko
INSERT INTO episodes (id, podcast_id, title, short_title, slug, youtube_url, date, location, created_at, updated_at)
SELECT uuidv7(), id, 'Comprendre les SLM (Small Model Language) avec Anastasia Stasenko', 'S01E09', 'comprendre-les-slm-small-model-language-avec-anastasia-stasenko', 'https://www.youtube.com/watch?v=wirmd5kCWok', '2026-02-17', 'Néon Noir', now(), now()
FROM podcasts WHERE name = 'À la French';
INSERT INTO speakers (id, first_name, last_name, role, handle, created_at, updated_at) VALUES
    (uuidv7(), 'Anastasia', 'Stasenko', 'guest', NULL, now(), now());
INSERT INTO episode_speakers (episode_id, speaker_id)
SELECT e.id, s.id FROM episodes e CROSS JOIN speakers s WHERE e.slug = 'comprendre-les-slm-small-model-language-avec-anastasia-stasenko' AND (s.role = 'owner' OR (s.first_name, s.last_name) IN (('Anastasia', 'Stasenko')));
-- Livre « Système 1 / Système 2 : Les deux vitesses de la pensée » : Kahneman cité à propos du Hierarchical Reasoning Model.
INSERT INTO books (id, title, author, isbn, created_at, updated_at) VALUES
    (uuidv7(), 'Système 1 / Système 2 : Les deux vitesses de la pensée', 'Daniel Kahneman', '9782080489975', now(), now());
INSERT INTO episode_books (episode_id, book_id)
SELECT e.id, b.id FROM episodes e CROSS JOIN books b WHERE e.slug = 'comprendre-les-slm-small-model-language-avec-anastasia-stasenko' AND b.title IN ('Système 1 / Système 2 : Les deux vitesses de la pensée');

-- S01E10 · 2026-02-24 · Les techs de l'Etat développent la Suite Numérique avec Samuel Paccoud
INSERT INTO episodes (id, podcast_id, title, short_title, slug, youtube_url, date, location, created_at, updated_at)
SELECT uuidv7(), id, 'Les techs de l''Etat développent la Suite Numérique avec Samuel Paccoud', 'S01E10', 'les-techs-de-l-etat-developpent-la-suite-numerique-avec-samuel-paccoud', 'https://www.youtube.com/watch?v=aWCk_zhNeQ0', '2026-02-24', 'Néon Noir', now(), now()
FROM podcasts WHERE name = 'À la French';
INSERT INTO speakers (id, first_name, last_name, role, handle, created_at, updated_at) VALUES
    (uuidv7(), 'Samuel', 'Paccoud', 'guest', NULL, now(), now());
INSERT INTO episode_speakers (episode_id, speaker_id)
SELECT e.id, s.id FROM episodes e CROSS JOIN speakers s WHERE e.slug = 'les-techs-de-l-etat-developpent-la-suite-numerique-avec-samuel-paccoud' AND (s.role = 'owner' OR (s.first_name, s.last_name) IN (('Samuel', 'Paccoud')));

-- S01E11 · 2026-03-03 · ♟️IA face aux échecs  avec Laurent Fressinet, Grand Maître.
INSERT INTO episodes (id, podcast_id, title, short_title, slug, youtube_url, date, location, created_at, updated_at)
SELECT uuidv7(), id, '♟️IA face aux échecs  avec Laurent Fressinet, Grand Maître.', 'S01E11', 'ia-face-aux-echecs-avec-laurent-fressinet-grand-maitre', 'https://www.youtube.com/watch?v=8hLPNQKjZG8', '2026-03-03', 'Néon Noir', now(), now()
FROM podcasts WHERE name = 'À la French';
INSERT INTO speakers (id, first_name, last_name, role, handle, created_at, updated_at) VALUES
    (uuidv7(), 'Laurent', 'Fressinet', 'guest', NULL, now(), now());
INSERT INTO episode_speakers (episode_id, speaker_id)
SELECT e.id, s.id FROM episodes e CROSS JOIN speakers s WHERE e.slug = 'ia-face-aux-echecs-avec-laurent-fressinet-grand-maitre' AND (s.role = 'owner' OR (s.first_name, s.last_name) IN (('Laurent', 'Fressinet')));
-- Livre « Froid Équateur » : La BD qui invente le chessboxing (le transcript dit 2003, la BD date de 1992).
INSERT INTO books (id, title, author, isbn, created_at, updated_at) VALUES
    (uuidv7(), 'Froid Équateur', 'Enki Bilal', '9782203353299', now(), now()),
    (uuidv7(), 'Une boussole sur l''échiquier', 'Xavier Parmentier', '9782916340029', now(), now());
INSERT INTO episode_books (episode_id, book_id)
SELECT e.id, b.id FROM episodes e CROSS JOIN books b WHERE e.slug = 'ia-face-aux-echecs-avec-laurent-fressinet-grand-maitre' AND b.title IN ('Froid Équateur', 'Une boussole sur l''échiquier');

-- S01E12 · 2026-03-10 · Quand la dette technique devient un cauchemar ?
INSERT INTO episodes (id, podcast_id, title, short_title, slug, youtube_url, date, location, created_at, updated_at)
SELECT uuidv7(), id, 'Quand la dette technique devient un cauchemar ?', 'S01E12', 'quand-la-dette-technique-devient-un-cauchemar', 'https://www.youtube.com/watch?v=VmIEhV57_Nw', '2026-03-10', 'Néon Noir', now(), now()
FROM podcasts WHERE name = 'À la French';
INSERT INTO episode_speakers (episode_id, speaker_id)
SELECT e.id, s.id FROM episodes e CROSS JOIN speakers s WHERE e.slug = 'quand-la-dette-technique-devient-un-cauchemar' AND (s.role = 'owner');
-- Livre « Continuous API Management » : Le livre de Mehdi, cité en plaisantant sur le design d'API.
-- Livre « Building Microservices » : Sam Newman : une interface sert autant à cacher qu'à exposer.
INSERT INTO books (id, title, author, isbn, created_at, updated_at) VALUES
    (uuidv7(), 'Building Microservices', 'Sam Newman', '9781492034025', now(), now());
INSERT INTO episode_books (episode_id, book_id)
SELECT e.id, b.id FROM episodes e CROSS JOIN books b WHERE e.slug = 'quand-la-dette-technique-devient-un-cauchemar' AND b.title IN ('Continuous API Management', 'Continuous API Management, 2nd Edition', 'Building Microservices');

-- S01E13 · 2026-03-17 · DataCenters dans l'Espace : toutes les réponses techniques, économiques et écologiques!
INSERT INTO episodes (id, podcast_id, title, short_title, slug, youtube_url, date, location, created_at, updated_at)
SELECT uuidv7(), id, 'DataCenters dans l''Espace : toutes les réponses techniques, économiques et écologiques!', 'S01E13', 'datacenters-dans-l-espace-toutes-les-reponses-techniques-economiques-et-ecologiques', 'https://www.youtube.com/watch?v=r6HIxQakESo', '2026-03-17', 'Néon Noir', now(), now()
FROM podcasts WHERE name = 'À la French';
INSERT INTO episode_speakers (episode_id, speaker_id)
SELECT e.id, s.id FROM episodes e CROSS JOIN speakers s WHERE e.slug = 'datacenters-dans-l-espace-toutes-les-reponses-techniques-economiques-et-ecologiques' AND (s.role = 'owner');

-- S01E14 · 2026-03-24 · 📱 Gaël Duval a créé /e/OS, le projet open source mobile qui nous libère de Google & Apple.
INSERT INTO episodes (id, podcast_id, title, short_title, slug, youtube_url, date, location, created_at, updated_at)
SELECT uuidv7(), id, '📱 Gaël Duval a créé /e/OS, le projet open source mobile qui nous libère de Google & Apple.', 'S01E14', 'gael-duval-a-cree-e-os-le-projet-open-source-mobile-qui-nous-libere-de-google-apple', 'https://www.youtube.com/watch?v=jQV7498NRQw', '2026-03-24', 'Néon Noir', now(), now()
FROM podcasts WHERE name = 'À la French';
INSERT INTO speakers (id, first_name, last_name, role, handle, created_at, updated_at) VALUES
    (uuidv7(), 'Gaël', 'Duval', 'guest', NULL, now(), now());
INSERT INTO episode_speakers (episode_id, speaker_id)
SELECT e.id, s.id FROM episodes e CROSS JOIN speakers s WHERE e.slug = 'gael-duval-a-cree-e-os-le-projet-open-source-mobile-qui-nous-libere-de-google-apple' AND (s.role = 'owner' OR (s.first_name, s.last_name) IN (('Gaël', 'Duval')));

-- S01E15 · 2026-03-31 · Notre Civilisation est-elle techniquement soutenable? Chiffres et Hypothèses ft Philiippe Bihouix
-- Livre « The End of the World Is Just the Beginning » : Peter Zeihan et la stabilisation de la population (01:03:20).
INSERT INTO episodes (id, podcast_id, title, short_title, slug, youtube_url, date, location, created_at, updated_at)
SELECT uuidv7(), id, 'Notre Civilisation est-elle techniquement soutenable? Chiffres et Hypothèses ft Philiippe Bihouix', 'S01E15', 'notre-civilisation-est-elle-techniquement-soutenable-chiffres-et-hypotheses-ft-philiippe-bihouix', 'https://www.youtube.com/watch?v=xHdZaufZrVI', '2026-03-31', 'Néon Noir', now(), now()
FROM podcasts WHERE name = 'À la French';
INSERT INTO speakers (id, first_name, last_name, role, handle, created_at, updated_at) VALUES
    (uuidv7(), 'Philippe', 'Bihouix', 'guest', NULL, now(), now());
INSERT INTO episode_speakers (episode_id, speaker_id)
SELECT e.id, s.id FROM episodes e CROSS JOIN speakers s WHERE e.slug = 'notre-civilisation-est-elle-techniquement-soutenable-chiffres-et-hypotheses-ft-philiippe-bihouix' AND (s.role = 'owner' OR (s.first_name, s.last_name) IN (('Philippe', 'Bihouix')));
-- Livre « Ressources : un défi pour l'humanité » : La BD de l'invité, sujet de l'épisode.
-- Livre « La Fin de l'éternité » : Le transcript dit « la fin des temps » d'Asimov.
-- Livre « Face aux feux du soleil » : 01:04:06, le meurtre sur Solaria, dans le cycle des robots.
-- Livre « The Wandering Earth » : 00:12:53, le transcript dit « Sing ».
-- Livre « L'Âge des low tech » : 00:37:37, « c'est un truc que tu dis dans ton livre ».
-- Livre « The Expanse » : Seule SF qui traite correctement les limites physiques selon Mehdi.
-- Livre « Road to Survival » : Traduit « La Faim du monde » (1948).
-- Livre « Our Plundered Planet » : Traduit « La Planète au pillage » (1948).
-- Livre « Homo detritus » : Recommandé : l'histoire du déchet.
-- Livre « Utopia » : Cité à la fin de l'épisode.
INSERT INTO books (id, title, author, isbn, created_at, updated_at) VALUES
    (uuidv7(), 'Ressources : un défi pour l''humanité', 'Philippe Bihouix, Vincent Perriot', '9782203275980', now(), now()),
    (uuidv7(), 'La Fin de l''éternité', 'Isaac Asimov', '9782070779307', now(), now()),
    (uuidv7(), 'Face aux feux du soleil', 'Isaac Asimov', '9782290327944', now(), now()),
    (uuidv7(), 'The Wandering Earth', 'Liu Cixin', '9781784978518', now(), now()),
    (uuidv7(), 'L''Âge des low tech', 'Philippe Bihouix', '9782021160727', now(), now()),
    (uuidv7(), 'The Expanse', 'James S. A. Corey', '9780316129084', now(), now()),
    (uuidv7(), 'Road to Survival', 'William Vogt', '9780548385166', now(), now()),
    (uuidv7(), 'Our Plundered Planet', 'Fairfield Osborn', '9780316666084', now(), now()),
    (uuidv7(), 'Homo detritus', 'Baptiste Monsaingeon', '9782021352603', now(), now()),
    (uuidv7(), 'Utopia', 'Thomas More', '9780140449105', now(), now()),
    (uuidv7(), 'The End of the World Is Just the Beginning', 'Peter Zeihan', '9780063230477', now(), now());
INSERT INTO episode_books (episode_id, book_id)
SELECT e.id, b.id FROM episodes e CROSS JOIN books b WHERE e.slug = 'notre-civilisation-est-elle-techniquement-soutenable-chiffres-et-hypotheses-ft-philiippe-bihouix' AND b.title IN ('Ressources : un défi pour l''humanité', 'La Fin de l''éternité', 'Face aux feux du soleil', 'The Wandering Earth', 'L''Âge des low tech', 'The Expanse', 'Road to Survival', 'Our Plundered Planet', 'Homo detritus', 'Utopia', 'The End of the World Is Just the Beginning');

-- S01E16 · 2026-04-07 · IA : Tout va trop vite! On fait le point avec vous pour comprendre les dernières annonces tech!
INSERT INTO episodes (id, podcast_id, title, short_title, slug, youtube_url, date, location, created_at, updated_at)
SELECT uuidv7(), id, 'IA : Tout va trop vite! On fait le point avec vous pour comprendre les dernières annonces tech!', 'S01E16', 'ia-tout-va-trop-vite-on-fait-le-point-avec-vous-pour-comprendre-les-dernieres-annonces-tech', 'https://www.youtube.com/watch?v=AYj9NPO6txM', '2026-04-07', 'Néon Noir', now(), now()
FROM podcasts WHERE name = 'À la French';
INSERT INTO episode_speakers (episode_id, speaker_id)
SELECT e.id, s.id FROM episodes e CROSS JOIN speakers s WHERE e.slug = 'ia-tout-va-trop-vite-on-fait-le-point-avec-vous-pour-comprendre-les-dernieres-annonces-tech' AND (s.role = 'owner');

-- S01E17 · 2026-04-14 · Chacun son IA, une IA pour chacun, et en open source.
INSERT INTO episodes (id, podcast_id, title, short_title, slug, youtube_url, date, location, created_at, updated_at)
SELECT uuidv7(), id, 'Chacun son IA, une IA pour chacun, et en open source.', 'S01E17', 'chacun-son-ia-une-ia-pour-chacun-et-en-open-source', 'https://www.youtube.com/watch?v=qskluMdyVFg', '2026-04-14', 'Néon Noir', now(), now()
FROM podcasts WHERE name = 'À la French';
INSERT INTO episode_speakers (episode_id, speaker_id)
SELECT e.id, s.id FROM episodes e CROSS JOIN speakers s WHERE e.slug = 'chacun-son-ia-une-ia-pour-chacun-et-en-open-source' AND (s.role = 'owner');

-- S01E18 · 2026-04-21 · On débat IA avec Monsieur Phi.
-- Thibaut Giraud est Monsieur Phi.
INSERT INTO episodes (id, podcast_id, title, short_title, slug, youtube_url, date, location, created_at, updated_at)
SELECT uuidv7(), id, 'On débat IA avec Monsieur Phi.', 'S01E18', 'on-debat-ia-avec-monsieur-phi', 'https://www.youtube.com/watch?v=eAdI61g1bFs', '2026-04-21', 'Néon Noir', now(), now()
FROM podcasts WHERE name = 'À la French';
INSERT INTO speakers (id, first_name, last_name, role, handle, created_at, updated_at) VALUES
    (uuidv7(), 'Thibaut', 'Giraud', 'guest', NULL, now(), now());
INSERT INTO episode_speakers (episode_id, speaker_id)
SELECT e.id, s.id FROM episodes e CROSS JOIN speakers s WHERE e.slug = 'on-debat-ia-avec-monsieur-phi' AND (s.role = 'owner' OR (s.first_name, s.last_name) IN (('Thibaut', 'Giraud')));
-- Livre « La Parole aux machines » : Le livre de l'invité, recommandé par Mehdi.
INSERT INTO books (id, title, author, isbn, created_at, updated_at) VALUES
    (uuidv7(), 'La Parole aux machines', 'Thibaut Giraud', '9782246841654', now(), now());
INSERT INTO episode_books (episode_id, book_id)
SELECT e.id, b.id FROM episodes e CROSS JOIN books b WHERE e.slug = 'on-debat-ia-avec-monsieur-phi' AND b.title IN ('La Parole aux machines');

-- S01E19 · 2026-04-28 · 🛠️ La résilience tech avec le pionnier Tariq Krim
INSERT INTO episodes (id, podcast_id, title, short_title, slug, youtube_url, date, location, created_at, updated_at)
SELECT uuidv7(), id, '🛠️ La résilience tech avec le pionnier Tariq Krim', 'S01E19', 'la-resilience-tech-avec-le-pionnier-tariq-krim', 'https://www.youtube.com/watch?v=gEkFdXmiRJs', '2026-04-28', 'Néon Noir', now(), now()
FROM podcasts WHERE name = 'À la French';
INSERT INTO speakers (id, first_name, last_name, role, handle, created_at, updated_at) VALUES
    (uuidv7(), 'Tariq', 'Krim', 'guest', NULL, now(), now());
INSERT INTO episode_speakers (episode_id, speaker_id)
SELECT e.id, s.id FROM episodes e CROSS JOIN speakers s WHERE e.slug = 'la-resilience-tech-avec-le-pionnier-tariq-krim' AND (s.role = 'owner' OR (s.first_name, s.last_name) IN (('Tariq', 'Krim')));
-- Livre « Cyberwar » : Kathleen Hall Jamieson sur l'élection de Trump en 2016.
-- Livre « Hypnocratie » : Le livre dont l'auteur n'existe pas.
INSERT INTO books (id, title, author, isbn, created_at, updated_at) VALUES
    (uuidv7(), 'Cyberwar', 'Kathleen Hall Jamieson', '9780190058838', now(), now()),
    (uuidv7(), 'Hypnocratie', 'Jianwei Xun', '9782487699151', now(), now()),
    (uuidv7(), 'Le Thomson TO7, saga du premier micro-ordinateur grand public français', 'Michel Leduc', '9782820818720', now(), now());
INSERT INTO episode_books (episode_id, book_id)
SELECT e.id, b.id FROM episodes e CROSS JOIN books b WHERE e.slug = 'la-resilience-tech-avec-le-pionnier-tariq-krim' AND b.title IN ('Cyberwar', 'Hypnocratie', 'Le Thomson TO7, saga du premier micro-ordinateur grand public français');

-- S01E20 · 2026-05-05 · L’Open source a changé : AI Slop, Prompt Request, Clean room engineering…
INSERT INTO episodes (id, podcast_id, title, short_title, slug, youtube_url, date, location, created_at, updated_at)
SELECT uuidv7(), id, 'L’Open source a changé : AI Slop, Prompt Request, Clean room engineering…', 'S01E20', 'lopen-source-a-change-ai-slop-prompt-request-clean-room-engineering', 'https://www.youtube.com/watch?v=_0-PeP_MXgU', '2026-05-05', 'Néon Noir', now(), now()
FROM podcasts WHERE name = 'À la French';
INSERT INTO episode_speakers (episode_id, speaker_id)
SELECT e.id, s.id FROM episodes e CROSS JOIN speakers s WHERE e.slug = 'lopen-source-a-change-ai-slop-prompt-request-clean-room-engineering' AND (s.role = 'owner');

-- S01E21 · 2026-05-12 · La dérive idéologique de la Tech (Dark Enlightenment & GAFAM)
INSERT INTO episodes (id, podcast_id, title, short_title, slug, youtube_url, date, location, created_at, updated_at)
SELECT uuidv7(), id, 'La dérive idéologique de la Tech (Dark Enlightenment & GAFAM)', 'S01E21', 'la-derive-ideologique-de-la-tech-dark-enlightenment-gafam', 'https://www.youtube.com/watch?v=PdhUYxwd1Og', '2026-05-12', 'Néon Noir', now(), now()
FROM podcasts WHERE name = 'À la French';
INSERT INTO speakers (id, first_name, last_name, role, handle, created_at, updated_at) VALUES
    (uuidv7(), 'Francesca', 'Musiani', 'guest', NULL, now(), now()),
    (uuidv7(), 'Olivier', 'Alexandre', 'guest', NULL, now(), now());
INSERT INTO episode_speakers (episode_id, speaker_id)
SELECT e.id, s.id FROM episodes e CROSS JOIN speakers s WHERE e.slug = 'la-derive-ideologique-de-la-tech-dark-enlightenment-gafam' AND (s.role = 'owner' OR (s.first_name, s.last_name) IN (('Francesca', 'Musiani'), ('Olivier', 'Alexandre')));
-- Livre « La Tech : Quand la Silicon Valley refait le monde » : Le livre d'Olivier Alexandre (version française et version anglaise augmentée).
-- Livre « Concealing for Freedom » : Le livre de Francesca Musiani avec Ksenia Ermoshina, chapitre sur Signal.
-- Livre « Technologies partout, démocratie nulle part » : Cité par Mehdi en fin d'épisode.
INSERT INTO books (id, title, author, isbn, created_at, updated_at) VALUES
    (uuidv7(), 'La Tech : Quand la Silicon Valley refait le monde', 'Olivier Alexandre', '9782021520187', now(), now()),
    (uuidv7(), 'Concealing for Freedom', 'Ksenia Ermoshina, Francesca Musiani', '9781912729227', now(), now()),
    (uuidv7(), 'Technologies partout, démocratie nulle part', 'Irénée Régnauld, Yaël Benayoun', '9782364052024', now(), now());
INSERT INTO episode_books (episode_id, book_id)
SELECT e.id, b.id FROM episodes e CROSS JOIN books b WHERE e.slug = 'la-derive-ideologique-de-la-tech-dark-enlightenment-gafam' AND b.title IN ('La Tech : Quand la Silicon Valley refait le monde', 'Concealing for Freedom', 'Technologies partout, démocratie nulle part');

-- S01E22 · 2026-05-19 · La vérité sans tabous sur la Souveraineté Numérique Française. 🇫🇷
INSERT INTO episodes (id, podcast_id, title, short_title, slug, youtube_url, date, location, created_at, updated_at)
SELECT uuidv7(), id, 'La vérité sans tabous sur la Souveraineté Numérique Française. 🇫🇷', 'S01E22', 'la-verite-sans-tabous-sur-la-souverainete-numerique-francaise', 'https://www.youtube.com/watch?v=rCjJwYk40uo', '2026-05-19', 'Néon Noir', now(), now()
FROM podcasts WHERE name = 'À la French';
INSERT INTO episode_speakers (episode_id, speaker_id)
SELECT e.id, s.id FROM episodes e CROSS JOIN speakers s WHERE e.slug = 'la-verite-sans-tabous-sur-la-souverainete-numerique-francaise' AND (s.role = 'owner');
-- Livre « The World Is Flat » : Thomas Friedman et l'imbrication des chaînes logistiques.
INSERT INTO books (id, title, author, isbn, created_at, updated_at) VALUES
    (uuidv7(), 'The World Is Flat', 'Thomas L. Friedman', '9780312425074', now(), now());
INSERT INTO episode_books (episode_id, book_id)
SELECT e.id, b.id FROM episodes e CROSS JOIN books b WHERE e.slug = 'la-verite-sans-tabous-sur-la-souverainete-numerique-francaise' AND b.title IN ('The World Is Flat');

-- S01E23 · 2026-05-26 · Comment OpenAI prépare sa révolution
INSERT INTO episodes (id, podcast_id, title, short_title, slug, youtube_url, date, location, created_at, updated_at)
SELECT uuidv7(), id, 'Comment OpenAI prépare sa révolution', 'S01E23', 'comment-openai-prepare-sa-revolution', 'https://www.youtube.com/watch?v=MeMydRPS63g', '2026-05-26', 'Néon Noir', now(), now()
FROM podcasts WHERE name = 'À la French';
INSERT INTO speakers (id, first_name, last_name, role, handle, created_at, updated_at) VALUES
    (uuidv7(), 'Romain', 'Huet', 'guest', NULL, now(), now());
INSERT INTO episode_speakers (episode_id, speaker_id)
SELECT e.id, s.id FROM episodes e CROSS JOIN speakers s WHERE e.slug = 'comment-openai-prepare-sa-revolution' AND (s.role = 'owner' OR (s.first_name, s.last_name) IN (('Romain', 'Huet')));

-- S01E24 · 2026-06-02 · L'IA menace le Wikipedia que l'on connait.
INSERT INTO episodes (id, podcast_id, title, short_title, slug, youtube_url, date, location, created_at, updated_at)
SELECT uuidv7(), id, 'L''IA menace le Wikipedia que l''on connait.', 'S01E24', 'l-ia-menace-le-wikipedia-que-l-on-connait', 'https://www.youtube.com/watch?v=PkauywleOcA', '2026-06-02', 'Néon Noir', now(), now()
FROM podcasts WHERE name = 'À la French';
INSERT INTO speakers (id, first_name, last_name, role, handle, created_at, updated_at) VALUES
    (uuidv7(), 'Christophe', 'Henner', 'guest', NULL, now(), now());
INSERT INTO episode_speakers (episode_id, speaker_id)
SELECT e.id, s.id FROM episodes e CROSS JOIN speakers s WHERE e.slug = 'l-ia-menace-le-wikipedia-que-l-on-connait' AND (s.role = 'owner' OR (s.first_name, s.last_name) IN (('Christophe', 'Henner')));

-- S01E25 · 2026-06-09 · Élections, vote, lois, pétitions : ce que peut la tech pour la démocratie
INSERT INTO episodes (id, podcast_id, title, short_title, slug, youtube_url, date, location, created_at, updated_at)
SELECT uuidv7(), id, 'Élections, vote, lois, pétitions : ce que peut la tech pour la démocratie', 'S01E25', 'elections-vote-lois-petitions-ce-que-peut-la-tech-pour-la-democratie', 'https://www.youtube.com/watch?v=xlhJc8R714Y', '2026-06-09', 'Néon Noir', now(), now()
FROM podcasts WHERE name = 'À la French';
INSERT INTO speakers (id, first_name, last_name, role, handle, created_at, updated_at) VALUES
    (uuidv7(), 'Valentin', 'Chaput', 'guest', NULL, now(), now());
INSERT INTO episode_speakers (episode_id, speaker_id)
SELECT e.id, s.id FROM episodes e CROSS JOIN speakers s WHERE e.slug = 'elections-vote-lois-petitions-ce-que-peut-la-tech-pour-la-democratie' AND (s.role = 'owner' OR (s.first_name, s.last_name) IN (('Valentin', 'Chaput')));

-- S01E26 · 2026-06-16 · Comment les grandes boites du quotidien deviennent des boites tech ? Partie 1/2 #DevSummit :
-- Meriem Berkane (CTO ADEO) et Romain Taillade (CTO Decathlon).
INSERT INTO episodes (id, podcast_id, title, short_title, slug, youtube_url, date, location, created_at, updated_at)
SELECT uuidv7(), id, 'Comment les grandes boites du quotidien deviennent des boites tech ? Partie 1/2 #DevSummit :', 'S01E26', 'comment-les-grandes-boites-du-quotidien-deviennent-des-boites-tech-partie-1', 'https://www.youtube.com/watch?v=1jQrqRLAr4w', '2026-06-16', 'Ronchin (DevSummit)', now(), now()
FROM podcasts WHERE name = 'À la French';
INSERT INTO speakers (id, first_name, last_name, role, handle, created_at, updated_at) VALUES
    (uuidv7(), 'Meriem', 'Berkane', 'guest', NULL, now(), now()),
    (uuidv7(), 'Romain', 'Taillade', 'guest', NULL, now(), now());
INSERT INTO episode_speakers (episode_id, speaker_id)
SELECT e.id, s.id FROM episodes e CROSS JOIN speakers s WHERE e.slug = 'comment-les-grandes-boites-du-quotidien-deviennent-des-boites-tech-partie-1' AND (s.role = 'owner' OR (s.first_name, s.last_name) IN (('Meriem', 'Berkane'), ('Romain', 'Taillade')));
-- Livre « Ask Your Developer » : Jeff Lawson (Twilio) sur le make or buy.
INSERT INTO books (id, title, author, isbn, created_at, updated_at) VALUES
    (uuidv7(), 'Ask Your Developer', 'Jeff Lawson', '9780063018297', now(), now());
INSERT INTO episode_books (episode_id, book_id)
SELECT e.id, b.id FROM episodes e CROSS JOIN books b WHERE e.slug = 'comment-les-grandes-boites-du-quotidien-deviennent-des-boites-tech-partie-1' AND b.title IN ('Ask Your Developer');

-- S01E27 · 2026-06-18 · Comment l’IA agentique bouscule les Grands Groupes ? Partie 2/2 #DevSummit
-- Matthieu Grymonprez (CDO ADEO).
INSERT INTO episodes (id, podcast_id, title, short_title, slug, youtube_url, date, location, created_at, updated_at)
SELECT uuidv7(), id, 'Comment l’IA agentique bouscule les Grands Groupes ? Partie 2/2 #DevSummit', 'S01E27', 'comment-l-ia-agentique-bouscule-les-grands-groupes-partie-2', 'https://www.youtube.com/watch?v=p4yg2JCAw-s', '2026-06-18', 'Ronchin (DevSummit)', now(), now()
FROM podcasts WHERE name = 'À la French';
INSERT INTO speakers (id, first_name, last_name, role, handle, created_at, updated_at) VALUES
    (uuidv7(), 'Matthieu', 'Grymonprez', 'guest', NULL, now(), now());
INSERT INTO episode_speakers (episode_id, speaker_id)
SELECT e.id, s.id FROM episodes e CROSS JOIN speakers s WHERE e.slug = 'comment-l-ia-agentique-bouscule-les-grands-groupes-partie-2' AND (s.role = 'owner' OR (s.first_name, s.last_name) IN (('Matthieu', 'Grymonprez')));

-- S01E28 · 2026-06-23 · La relève de la tech mondiale se fera À La French ( ZML, KYBER, VSORA, SiPearl)
INSERT INTO episodes (id, podcast_id, title, short_title, slug, youtube_url, date, location, created_at, updated_at)
SELECT uuidv7(), id, 'La relève de la tech mondiale se fera À La French ( ZML, KYBER, VSORA, SiPearl)', 'S01E28', 'la-releve-de-la-tech-mondiale-se-fera-a-la-french', 'https://www.youtube.com/watch?v=R8aLJcUZwUU', '2026-06-23', 'Néon Noir', now(), now()
FROM podcasts WHERE name = 'À la French';
INSERT INTO episode_speakers (episode_id, speaker_id)
SELECT e.id, s.id FROM episodes e CROSS JOIN speakers s WHERE e.slug = 'la-releve-de-la-tech-mondiale-se-fera-a-la-french' AND (s.role = 'owner');

-- S01E29 · 2026-06-30 · Ils ont effacé la prod! Histoires vécues de backup, rançons, et cloud défaillants
-- Gilles Chehade (OpenBSD, OpenSMTPD) et Julien Mangeard (ex-CTO de Veepee).
INSERT INTO episodes (id, podcast_id, title, short_title, slug, youtube_url, date, location, created_at, updated_at)
SELECT uuidv7(), id, 'Ils ont effacé la prod! Histoires vécues de backup, rançons, et cloud défaillants', 'S01E29', 'ils-ont-efface-la-prod-histoires-vecues-de-backup-rancons-et-cloud-defaillants', 'https://www.youtube.com/watch?v=Unp40gp3WRs', '2026-06-30', 'Néon Noir', now(), now()
FROM podcasts WHERE name = 'À la French';
INSERT INTO speakers (id, first_name, last_name, role, handle, created_at, updated_at) VALUES
    (uuidv7(), 'Gilles', 'Chehade', 'guest', NULL, now(), now()),
    (uuidv7(), 'Julien', 'Mangeard', 'guest', NULL, now(), now());
INSERT INTO episode_speakers (episode_id, speaker_id)
SELECT e.id, s.id FROM episodes e CROSS JOIN speakers s WHERE e.slug = 'ils-ont-efface-la-prod-histoires-vecues-de-backup-rancons-et-cloud-defaillants' AND (s.role = 'owner' OR (s.first_name, s.last_name) IN (('Gilles', 'Chehade'), ('Julien', 'Mangeard')));

-- S01E30 · 2026-07-07 · Les Worlds Models : l’IA post LLM, expliqué par Yann LeCun
INSERT INTO episodes (id, podcast_id, title, short_title, slug, youtube_url, date, location, created_at, updated_at)
SELECT uuidv7(), id, 'Les Worlds Models : l’IA post LLM, expliqué par Yann LeCun', 'S01E30', 'les-worlds-models-lia-post-llm-explique-par-yann-lecun', 'https://www.youtube.com/watch?v=m7ywFu3Yqh8', '2026-07-07', 'Néon Noir', now(), now()
FROM podcasts WHERE name = 'À la French';
INSERT INTO speakers (id, first_name, last_name, role, handle, created_at, updated_at) VALUES
    (uuidv7(), 'Yann', 'LeCun', 'guest', NULL, now(), now());
INSERT INTO episode_speakers (episode_id, speaker_id)
SELECT e.id, s.id FROM episodes e CROSS JOIN speakers s WHERE e.slug = 'les-worlds-models-lia-post-llm-explique-par-yann-lecun' AND (s.role = 'owner' OR (s.first_name, s.last_name) IN (('Yann', 'LeCun')));

-- S01-BONUS · 2026-07-28 · Épisode BONUS : recap saison 1 et annonces
INSERT INTO episodes (id, podcast_id, title, short_title, slug, youtube_url, date, location, created_at, updated_at)
SELECT uuidv7(), id, 'Épisode BONUS : recap saison 1 et annonces', 'S01-BONUS', 'episode-bonus-recap-saison-1-et-annonces', 'https://www.youtube.com/watch?v=W8l9L3CTmD4', '2026-07-28', 'Néon Noir', now(), now()
FROM podcasts WHERE name = 'À la French';
INSERT INTO episode_speakers (episode_id, speaker_id)
SELECT e.id, s.id FROM episodes e CROSS JOIN speakers s WHERE e.slug = 'episode-bonus-recap-saison-1-et-annonces' AND (s.role = 'owner');

-- ============================================================================
-- SAISON 2
-- ============================================================================

-- S02E01 · 2026-09-15 · Rachat de Hugging Face,  les modèles chinois, la bulle des tokens : L'IA devient folle.
INSERT INTO episodes (id, podcast_id, title, short_title, slug, youtube_url, date, location, created_at, updated_at)
SELECT uuidv7(), id, 'Rachat de Hugging Face,  les modèles chinois, la bulle des tokens : L''IA devient folle.', 'S02E01', 'rachat-de-hugging-face-les-modeles-chinois-la-bulle-des-tokens-l-ia-devient-folle', 'https://www.youtube.com/watch?v=jL22Xn87iyA', '2026-09-15', 'Néon Noir', now(), now()
FROM podcasts WHERE name = 'À la French';
INSERT INTO episode_speakers (episode_id, speaker_id)
SELECT e.id, s.id FROM episodes e CROSS JOIN speakers s WHERE e.slug = 'rachat-de-hugging-face-les-modeles-chinois-la-bulle-des-tokens-l-ia-devient-folle' AND (s.role = 'owner');

-- S02E02 · 2026-09-22 · La Révolution des Robots Humanoïdes
INSERT INTO episodes (id, podcast_id, title, short_title, slug, youtube_url, date, location, created_at, updated_at)
SELECT uuidv7(), id, 'La Révolution des Robots Humanoïdes', 'S02E02', 'la-revolution-des-robots-humanoides', 'https://www.youtube.com/watch?v=Mw2q8jZmxjU', '2026-09-22', 'Néon Noir', now(), now()
FROM podcasts WHERE name = 'À la French';
INSERT INTO speakers (id, first_name, last_name, role, handle, created_at, updated_at) VALUES
    (uuidv7(), 'Rémi', 'Cadène', 'guest', NULL, now(), now());
INSERT INTO episode_speakers (episode_id, speaker_id)
SELECT e.id, s.id FROM episodes e CROSS JOIN speakers s WHERE e.slug = 'la-revolution-des-robots-humanoides' AND (s.role = 'owner' OR (s.first_name, s.last_name) IN (('Rémi', 'Cadène')));

-- S02E03 · 2026-09-29 · Comment fait-on de l’argent avec de l’open source ?
INSERT INTO episodes (id, podcast_id, title, short_title, slug, youtube_url, date, location, created_at, updated_at)
SELECT uuidv7(), id, 'Comment fait-on de l’argent avec de l’open source ?', 'S02E03', 'comment-fait-on-de-largent-avec-de-lopen-source', 'https://www.youtube.com/watch?v=acabHm6pi2s', '2026-09-29', 'Néon Noir', now(), now()
FROM podcasts WHERE name = 'À la French';
INSERT INTO episode_speakers (episode_id, speaker_id)
SELECT e.id, s.id FROM episodes e CROSS JOIN speakers s WHERE e.slug = 'comment-fait-on-de-largent-avec-de-lopen-source' AND (s.role = 'owner');
-- Livre « The Cathedral & the Bazaar » : Cité par JB, qui déconseille de le lire.
INSERT INTO books (id, title, author, isbn, created_at, updated_at) VALUES
    (uuidv7(), 'The Cathedral & the Bazaar', 'Eric S. Raymond', '9781565927247', now(), now());
INSERT INTO episode_books (episode_id, book_id)
SELECT e.id, b.id FROM episodes e CROSS JOIN books b WHERE e.slug = 'comment-fait-on-de-largent-avec-de-lopen-source' AND b.title IN ('The Cathedral & the Bazaar');

-- S02E04 · 2026-10-06 · Quand nos réseaux s'effondrent : Le plan de survie d'un hacker éthique | Gaël Musquet
INSERT INTO episodes (id, podcast_id, title, short_title, slug, youtube_url, date, location, created_at, updated_at)
SELECT uuidv7(), id, 'Quand nos réseaux s''effondrent : Le plan de survie d''un hacker éthique | Gaël Musquet', 'S02E04', 'quand-nos-reseaux-s-effondrent-le-plan-de-survie-d-un-hacker-ethique-gael-musquet', 'https://www.youtube.com/watch?v=Yoarrfn5Wf8', '2026-10-06', 'Néon Noir', now(), now()
FROM podcasts WHERE name = 'À la French';
INSERT INTO speakers (id, first_name, last_name, role, handle, created_at, updated_at) VALUES
    (uuidv7(), 'Gaël', 'Musquet', 'guest', NULL, now(), now());
INSERT INTO episode_speakers (episode_id, speaker_id)
SELECT e.id, s.id FROM episodes e CROSS JOIN speakers s WHERE e.slug = 'quand-nos-reseaux-s-effondrent-le-plan-de-survie-d-un-hacker-ethique-gael-musquet' AND (s.role = 'owner' OR (s.first_name, s.last_name) IN (('Gaël', 'Musquet')));
-- Livre « Bug » : Recommandé par l'invité : un radioamateur doit sauver le monde.
INSERT INTO books (id, title, author, isbn, created_at, updated_at) VALUES
    (uuidv7(), 'Bug', 'Enki Bilal', '9782203105782', now(), now());
INSERT INTO episode_books (episode_id, book_id)
SELECT e.id, b.id FROM episodes e CROSS JOIN books b WHERE e.slug = 'quand-nos-reseaux-s-effondrent-le-plan-de-survie-d-un-hacker-ethique-gael-musquet' AND b.title IN ('Bug');

-- S02E05 · 2026-10-13 · Comment penser sa startup IA native en 2026
INSERT INTO episodes (id, podcast_id, title, short_title, slug, youtube_url, date, location, created_at, updated_at)
SELECT uuidv7(), id, 'Comment penser sa startup IA native en 2026', 'S02E05', 'comment-penser-sa-startup-ia-native-en-2026', 'https://www.youtube.com/watch?v=ATc5dtUdosY', '2026-10-13', 'Station F (Google Startup Day)', now(), now()
FROM podcasts WHERE name = 'À la French';
INSERT INTO episode_speakers (episode_id, speaker_id)
SELECT e.id, s.id FROM episodes e CROSS JOIN speakers s WHERE e.slug = 'comment-penser-sa-startup-ia-native-en-2026' AND (s.role = 'owner');
-- Livre « When Machines Become Customers » : 00:34:28, le transcript dit « Selling to Robots » (60 % des achats recommandés par une IA d'ici 2030).
-- Livre « Selling to Machines » : 00:34:28, cité comme « Selling to Robots ».
INSERT INTO books (id, title, author, isbn, created_at, updated_at) VALUES
    (uuidv7(), 'When Machines Become Customers', 'Don Scheibenreif, Mark Raskino', '9798989080106', now(), now()),
    (uuidv7(), 'Selling to Machines: How to Build Products and Services for the AI Agents That Will Buy Them', 'Vincent Okolie', '9789786268248', now(), now());
INSERT INTO episode_books (episode_id, book_id)
SELECT e.id, b.id FROM episodes e CROSS JOIN books b WHERE e.slug = 'comment-penser-sa-startup-ia-native-en-2026' AND b.title IN ('When Machines Become Customers', 'Selling to Machines: How to Build Products and Services for the AI Agents That Will Buy Them');

-- S02E06 · 2026-10-20 · La révolution Deeptech : Quand l'IA réinvente la génétique, le climat et l'industrie
-- Myriam Terristi (Geoskin), Félix Raimundo (Tychobio), Alexandre Duval (Entalpic), Geoffrey Négiar (The Forecasting Company), Andrea Jacquemin (Beamy)
INSERT INTO episodes (id, podcast_id, title, short_title, slug, youtube_url, date, location, created_at, updated_at)
SELECT uuidv7(), id, 'La révolution Deeptech : Quand l''IA réinvente la génétique, le climat et l''industrie', 'S02E06', 'la-revolution-deeptech-quand-l-ia-reinvente-la-genetique-le-climat-et-l-industrie', 'https://www.youtube.com/watch?v=6aULoE_q5R0', '2026-10-20', 'Station F (Google Startup Day)', now(), now()
FROM podcasts WHERE name = 'À la French';
INSERT INTO speakers (id, first_name, last_name, role, handle, created_at, updated_at) VALUES
    (uuidv7(), 'Myriam', 'Terristi', 'guest', NULL, now(), now()),
    (uuidv7(), 'Félix', 'Raimundo', 'guest', NULL, now(), now()),
    (uuidv7(), 'Alexandre', 'Duval', 'guest', NULL, now(), now()),
    (uuidv7(), 'Geoffrey', 'Négiar', 'guest', NULL, now(), now()),
    (uuidv7(), 'Andrea', 'Jacquemin', 'guest', NULL, now(), now());
INSERT INTO episode_speakers (episode_id, speaker_id)
SELECT e.id, s.id FROM episodes e CROSS JOIN speakers s WHERE e.slug = 'la-revolution-deeptech-quand-l-ia-reinvente-la-genetique-le-climat-et-l-industrie' AND (s.role = 'owner' OR (s.first_name, s.last_name) IN (('Myriam', 'Terristi'), ('Félix', 'Raimundo'), ('Alexandre', 'Duval'), ('Geoffrey', 'Négiar'), ('Andrea', 'Jacquemin')));

-- S02E07 · 2026-10-27 · Comment l'IA est en train d'anéantir le marché de la RAM
-- Pas d'invité : le « 4 à la suite » fait deviner la RAM elle-même (née en 1966).
INSERT INTO episodes (id, podcast_id, title, short_title, slug, youtube_url, date, location, created_at, updated_at)
SELECT uuidv7(), id, 'Comment l''IA est en train d''anéantir le marché de la RAM', 'S02E07', 'comment-l-ia-est-en-train-d-aneantir-le-marche-de-la-ram', 'https://www.youtube.com/watch?v=9XuHRYwD34w', '2026-10-27', 'Néon Noir', now(), now()
FROM podcasts WHERE name = 'À la French';
INSERT INTO episode_speakers (episode_id, speaker_id)
SELECT e.id, s.id FROM episodes e CROSS JOIN speakers s WHERE e.slug = 'comment-l-ia-est-en-train-d-aneantir-le-marche-de-la-ram' AND (s.role = 'owner');

-- S02E08 · 2026-11-03 · Virtualisation, Containers : On explique l'histoire du Cloud
INSERT INTO episodes (id, podcast_id, title, short_title, slug, youtube_url, date, location, created_at, updated_at)
SELECT uuidv7(), id, 'Virtualisation, Containers : On explique l''histoire du Cloud', 'S02E08', 'virtualisation-containers-on-explique-l-histoire-du-cloud', 'https://www.youtube.com/watch?v=TIGuISLc3i0', '2026-11-03', 'Néon Noir', now(), now()
FROM podcasts WHERE name = 'À la French';
INSERT INTO speakers (id, first_name, last_name, role, handle, created_at, updated_at) VALUES
    (uuidv7(), 'Olivier', 'Lambert', 'guest', NULL, now(), now());
INSERT INTO episode_speakers (episode_id, speaker_id)
SELECT e.id, s.id FROM episodes e CROSS JOIN speakers s WHERE e.slug = 'virtualisation-containers-on-explique-l-histoire-du-cloud' AND (s.role = 'owner' OR (s.first_name, s.last_name) IN (('Olivier', 'Lambert')));
-- Livre « Zen and the Art of Motorcycle Maintenance » : Référence du papier « Xen and the Art of Virtualization » (2003).
INSERT INTO books (id, title, author, isbn, created_at, updated_at) VALUES
    (uuidv7(), 'Zen and the Art of Motorcycle Maintenance', 'Robert M. Pirsig', '9780060839871', now(), now());
INSERT INTO episode_books (episode_id, book_id)
SELECT e.id, b.id FROM episodes e CROSS JOIN books b WHERE e.slug = 'virtualisation-containers-on-explique-l-histoire-du-cloud' AND b.title IN ('Zen and the Art of Motorcycle Maintenance');

-- S02E09 · 2026-11-10 · Comment le réseau électrique est devenu programmable
-- Le transcript écrit « Boris Dolet » : Boris Dolley, ingénieur RTE.
INSERT INTO episodes (id, podcast_id, title, short_title, slug, youtube_url, date, location, created_at, updated_at)
SELECT uuidv7(), id, 'Comment le réseau électrique est devenu programmable', 'S02E09', 'comment-le-reseau-electrique-est-devenu-programmable', 'https://www.youtube.com/watch?v=PqzAkvFCEow', '2026-11-10', 'Néon Noir', now(), now()
FROM podcasts WHERE name = 'À la French';
INSERT INTO speakers (id, first_name, last_name, role, handle, created_at, updated_at) VALUES
    (uuidv7(), 'Boris', 'Dolley', 'guest', NULL, now(), now());
INSERT INTO episode_speakers (episode_id, speaker_id)
SELECT e.id, s.id FROM episodes e CROSS JOIN speakers s WHERE e.slug = 'comment-le-reseau-electrique-est-devenu-programmable' AND (s.role = 'owner' OR (s.first_name, s.last_name) IN (('Boris', 'Dolley')));
-- Livre « Dans la fabrique de la transition énergétique » : ouvrage collectif dirigé par Christophe Bouneau, Le Bord de l'eau (le transcript dit « éditions Bordeleau »).
INSERT INTO books (id, title, author, isbn, created_at, updated_at) VALUES
    (uuidv7(), 'Dans la fabrique de la transition énergétique : une nouvelle histoire de l''électrification en France et en Europe de la fin du XIXe au cœur du XXIe siècle', 'Christophe Bouneau (dir.)', '9782385192402', now(), now());
INSERT INTO episode_books (episode_id, book_id)
SELECT e.id, b.id FROM episodes e CROSS JOIN books b WHERE e.slug = 'comment-le-reseau-electrique-est-devenu-programmable' AND b.title IN ('Dans la fabrique de la transition énergétique : une nouvelle histoire de l''électrification en France et en Europe de la fin du XIXe au cœur du XXIe siècle');

-- S02E10 · 2026-11-17 · PHP, Linux, SSL : l’IA trouve toutes les failles et pourquoi ça va continuer
-- Le transcript écrit « Alexandre Dobois » : Alexandre Daubois (PHP Foundation).
INSERT INTO episodes (id, podcast_id, title, short_title, slug, youtube_url, date, location, created_at, updated_at)
SELECT uuidv7(), id, 'PHP, Linux, SSL : l’IA trouve toutes les failles et pourquoi ça va continuer', 'S02E10', 'php-linux-ssl-lia-trouve-toutes-les-failles-et-pourquoi-ca-va-continuer', 'https://www.youtube.com/watch?v=ay-1QZZjlFU', '2026-11-17', 'Néon Noir', now(), now()
FROM podcasts WHERE name = 'À la French';
INSERT INTO speakers (id, first_name, last_name, role, handle, created_at, updated_at) VALUES
    (uuidv7(), 'Alexandre', 'Daubois', 'guest', NULL, now(), now());
INSERT INTO episode_speakers (episode_id, speaker_id)
SELECT e.id, s.id FROM episodes e CROSS JOIN speakers s WHERE e.slug = 'php-linux-ssl-lia-trouve-toutes-les-failles-et-pourquoi-ca-va-continuer' AND (s.role = 'owner' OR (s.first_name, s.last_name) IN (('Alexandre', 'Daubois')));

-- S02E11 · 2026-11-24 · Pourquoi 80% des confs tech Françaises vont disparaitre?
INSERT INTO episodes (id, podcast_id, title, short_title, slug, youtube_url, date, location, created_at, updated_at)
SELECT uuidv7(), id, 'Pourquoi 80% des confs tech Françaises vont disparaitre?', 'S02E11', 'pourquoi-80-des-confs-tech-francaises-vont-disparaitre', 'https://www.youtube.com/watch?v=ezA82u5tHks', '2026-11-24', 'Néon Noir', now(), now()
FROM podcasts WHERE name = 'À la French';
INSERT INTO episode_speakers (episode_id, speaker_id)
SELECT e.id, s.id FROM episodes e CROSS JOIN speakers s WHERE e.slug = 'pourquoi-80-des-confs-tech-francaises-vont-disparaitre' AND (s.role = 'owner');

-- S02E12 · 2026-12-08 · On reçoit Hugo Duminil-Copin (Médaille Fields)
INSERT INTO episodes (id, podcast_id, title, short_title, slug, youtube_url, date, location, created_at, updated_at)
SELECT uuidv7(), id, 'On reçoit Hugo Duminil-Copin (Médaille Fields)', 'S02E12', 'on-recoit-hugo-duminil-copin-medaille-fields', 'https://www.youtube.com/watch?v=TRUFVEFQ0RA', '2026-12-08', 'Néon Noir', now(), now()
FROM podcasts WHERE name = 'À la French';
INSERT INTO speakers (id, first_name, last_name, role, handle, created_at, updated_at) VALUES
    (uuidv7(), 'Hugo', 'Duminil-Copin', 'guest', NULL, now(), now());
INSERT INTO episode_speakers (episode_id, speaker_id)
SELECT e.id, s.id FROM episodes e CROSS JOIN speakers s WHERE e.slug = 'on-recoit-hugo-duminil-copin-medaille-fields' AND (s.role = 'owner' OR (s.first_name, s.last_name) IN (('Hugo', 'Duminil-Copin')));
-- Livre « De l'autre côté du tableau noir » : Le livre de l'invité, sujet de l'épisode.
-- Livre « Proofs from THE BOOK » : Le livre des plus belles preuves, d'après l'idée d'Erdős.
INSERT INTO books (id, title, author, isbn, created_at, updated_at) VALUES
    (uuidv7(), 'De l''autre côté du tableau noir', 'Hugo Duminil-Copin, Emmanuel Sander', '9782021617092', now(), now()),
    (uuidv7(), 'Proofs from THE BOOK', 'Martin Aigner, Günter M. Ziegler', '9783662572641', now(), now());
INSERT INTO episode_books (episode_id, book_id)
SELECT e.id, b.id FROM episodes e CROSS JOIN books b WHERE e.slug = 'on-recoit-hugo-duminil-copin-medaille-fields' AND b.title IN ('De l''autre côté du tableau noir', 'Proofs from THE BOOK');

COMMIT;
