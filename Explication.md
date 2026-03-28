Dossier => models
Rôle Exact => Le Moule : définit à quoi ressemble un objet (ex: un Film).
Communication => Tout le monde
Pourquoi => C'est la référence. Il définit les données (titre, durée) sans aucune logique SQL.

--

Dossier => repositories
Rôle Exact => L'Ouvrier SQL : c'est le seul qui touche à la base de données.
Communication => models/ et config/
Pourquoi => Pour isoler le SQL. Il transforme les lignes SQL en objets de tes modèles.

--

Dossier => services
Rôle Exact => Le Cerveau : gère la logique métier (calculs, vérification de conflits).
Communication => repositories
Pourquoi => Il s'assure que les règles sont respectées (ex: pas de chevauchement de séances) avant d'enregistrer.

--

Dossier => controllers
Rôle Exact => L'Aiguilleur : reçoit la demande du gérant et appelle le bon service.
Communication => services
Pourquoi => Il ne fait pas de calculs, il prépare juste la réponse (souvent en JSON) pour le frontend.

--

Dossier => index.php
Rôle Exact => Le Point d'entrée : le fichier qui reçoit toutes les requêtes HTTP.
Communication => controllers
Pourquoi => Il fait office de routeur pour envoyer la demande au bon contrôleur.

--

Exemple concret de flux :

Le Gérant veut créer une séance via index.js (Frontend).

ScreeningController reçoit les infos (ID film, ID salle, date).

ScreeningService vérifie : "Est-ce que la salle est libre pendant toute la durée du film ?".

Si oui, ScreeningRepository fait le INSERT INTO en SQL.
