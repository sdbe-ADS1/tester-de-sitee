SANABOTTÉ LINGERIE — E-COMMERCE PHP + MYSQL (Commande via WhatsApp)

1) PRÉREQUIS
   - PHP 8.0+
   - MySQL 5.7+ / MariaDB
   - PDO activé

2) INSTALLATION
   - Créez une base MySQL et un utilisateur (LWS).
   - Importez le fichier init.sql dans la base (phpMyAdmin).
   - Modifiez config.php : DB_*, BASE_URL, WHATSAPP_NUMBER (2250576130995), ADMIN_PASSWORD_HASH.
   - Uploadez tous les fichiers par FTP sur votre domaine.
   - Ouvrez /admin/login.php et changez le mot de passe admin (générez un nouveau hash).

3) GESTION PRODUITS
   - Admin -> Gérer les produits (ajout/modif/suppression).
   - Admin -> Import CSV (sku,name,price,image_url,description).

4) RECHERCHE & PERF
   - LIKE + FULLTEXT MySQL. Pour 10M+ produits: prévoir serveur dédié + OpenSearch/Elasticsearch.
   - Ajouter cache CDN côté LWS pour pages publiques.

5) COMMANDE WHATSAPP
   - Le bouton ouvre WhatsApp avec un message prérempli (respect des règles WhatsApp).
   - Pour WhatsApp Cloud API (envoi serveur à serveur), ajouter un petit service dédié.

6) PERSONNALISATION
   - Couleurs dans assets/style.css (rose poudré #F5A9B8).
   - Nom/slogan dans config.php.
   - Carte & réseaux dans config.php, page Contact.

Bonne vente !
