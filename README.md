Utilisateur: Administrateur
tache à faire:
Dans la basse:

Il faut créer la table session en exécutant cette commande SQL
"
    CREATE TABLE `sessions` (
        `id` varchar(255) NOT NULL,
        `user_id` bigint unsigned DEFAULT NULL,
        `ip_address` varchar(45) DEFAULT NULL,
        `user_agent` text DEFAULT NULL,
        `payload` longtext NOT NULL,
        `last_activity` int NOT NULL,
        PRIMARY KEY (`id`),
        KEY `sessions_user_id_index` (`user_id`),
        KEY `sessions_last_activity_index` (`last_activity`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
"
______________________________________________________
Ajouter un role(admin, etudiant, proofesseur)

Ajouter un utilisateur



Dans l'app:
1- Ajouter une année scolaire
2- Ajouter un département
3- Ajouter une classe
   |_ Vous pouver maintenant ajouter un étudiant
4- Ajouter un professeur
5- Ajouter un cours