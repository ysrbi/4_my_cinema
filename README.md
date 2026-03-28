My Cinema - YousFlix (Version Mac)

C'est une plateforme pour gérer les films, les salles (avec le soft delete pour pas tout casser) et le planning de séances type affichage aéroport.

L'installation sur Mac:

Le serveur : Pour vérifier si tu as bien PHP sur ton Mac, tape php -v dans ton terminal. Il faut au moins la 8.0 pour que les calculs de dates soieennt prise en comtpe.

Lancer le projet : Ouvre ton terminal dans le dossier du projet et lance le serveur de PHP : php -S localhost:8000

Accès : Ouvre Safari ou Chrome et tape http://localhost:8000/frontend/index.html.

Config de la base de données (No PHPMyAdmin)

Connexion à MySQL : mysql -u root -p (tape ton mdp si t'en as un, sinon juste Entrée).

Créer la base : CREATE DATABASE cinema_db;

Importer les tables : Tape cette commande pour injecter ton fichier SQL direct : mysql -u root -p cinema_db < database.sql

Vérification : Si ton utilisateur MySQL c'est pas root ou que t'as un mot de passe spécifique, oublie pas d'aller modifier les accès dans backend/config/database.php pour que le PHP puisse se connecter.

Utilisation du projet

Films : Tu peux ajouter tes films, on a géré l téléchargement d'images en base64.

Salles : Tu peux les créer, les modifier ou les désactiver. Attention, si tu supprimes une salle, y a une sécurité qui te prévient que ça va aussi shooter les séances qui sont dedans (Soft Delete).

Séances : Tu peux afficher, créer ou annuler une séance. Le système calcule tout seul si la salle est libre ou si ça va taper dans le créneau d'un autre film.
