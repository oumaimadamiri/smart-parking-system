-- --------------------------------------------------------
-- Création de la base de données : parking
-- --------------------------------------------------------

CREATE DATABASE IF NOT EXISTS `parking` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `parking`;

-- --------------------------------------------------------
-- Structure de la table `complet`
-- Gère la capacité totale et les places disponibles
-- --------------------------------------------------------

CREATE TABLE `complet` (
  `capacite` int(11) NOT NULL DEFAULT 3,
  `dispo` int(11) NOT NULL DEFAULT 3,
  `cmp` varchar(10) NOT NULL DEFAULT 'False'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insertion de la ligne par défaut
INSERT INTO `complet` (`capacite`, `dispo`, `cmp`) VALUES
(3, 3, 'False');

-- --------------------------------------------------------
-- Structure de la table `statut`
-- Gère l'état physique de chaque place (occupe/disponible)
-- --------------------------------------------------------

CREATE TABLE `statut` (
  `place` varchar(10) NOT NULL,
  `etat` varchar(20) NOT NULL DEFAULT 'disponible'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insertion des 3 places de parking
INSERT INTO `statut` (`place`, `etat`) VALUES
('PLACE1', 'disponible'),
('PLACE2', 'disponible'),
('PLACE3', 'disponible');

-- --------------------------------------------------------
-- Structure de la table `superviseur`
-- Stocke les comptes d'administration pour le tableau de bord
-- --------------------------------------------------------

CREATE TABLE `superviseur` (
  `id` int(11) NOT NULL,
  `user` varchar(50) NOT NULL,
  `mdp` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insertion du compte admin par défaut (A MODIFIER EN PRODUCTION)
INSERT INTO `superviseur` (`id`, `user`, `mdp`) VALUES
(1, 'admin', 'admin');

-- --------------------------------------------------------
-- Structure de la table `tags`
-- Gère les badges RFID autorisés
-- --------------------------------------------------------

CREATE TABLE `tags` (
  `id` int(11) NOT NULL,
  `tagid` varchar(50) NOT NULL,
  `nom` varchar(30) NOT NULL,
  `existant` varchar(10) NOT NULL DEFAULT 'non'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Structure de la table `vehicules`
-- Historique des passages (entrées / sorties)
-- --------------------------------------------------------

CREATE TABLE `vehicules` (
  `id` int(11) NOT NULL,
  `idv` int(11) NOT NULL,
  `dateE` date DEFAULT NULL,
  `heurE` time DEFAULT NULL,
  `dateS` date DEFAULT NULL,
  `heurS` time DEFAULT NULL,
  `duree` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Index et Clés Primaires
-- --------------------------------------------------------

ALTER TABLE `statut`
  ADD PRIMARY KEY (`place`);

ALTER TABLE `superviseur`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user` (`user`);

ALTER TABLE `tags`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tagid` (`tagid`);

ALTER TABLE `vehicules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_vehicule_tag` (`idv`);

-- --------------------------------------------------------
-- AUTO_INCREMENT
-- --------------------------------------------------------

ALTER TABLE `superviseur`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

ALTER TABLE `tags`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `vehicules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

-- --------------------------------------------------------
-- Contraintes pour les tables déchargées
-- --------------------------------------------------------

ALTER TABLE `vehicules`
  ADD CONSTRAINT `fk_vehicule_tag` FOREIGN KEY (`idv`) REFERENCES `tags` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
