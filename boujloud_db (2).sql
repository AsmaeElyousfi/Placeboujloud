-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Dec 04, 2026 at 11:39 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `boujloud_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `artistes`
--

CREATE TABLE `artistes` (
  `id` int(11) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `nom_en` varchar(255) DEFAULT NULL,
  `nom_ar` varchar(255) DEFAULT NULL,
  `description` text NOT NULL,
  `description_en` text DEFAULT NULL,
  `description_ar` text DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `categorie_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `artistes`
--

INSERT INTO `artistes` (`id`, `nom`, `nom_en`, `nom_ar`, `description`, `description_en`, `description_ar`, `image`, `categorie_id`) VALUES
(1, 'Troupe Ahidous', '', '', 'Ensemble traditionnel illustrant la richesse du folklore amazigh à travers des danses collectives et le jeu rythmé des bendirs.', 'Traditional ensemble showcasing the richness of Amazigh folklore through collective dances and the rhythmic playing of bendirs.', 'فرقة تقليدية تُبرز غنى الفولكلور الأمازيغي من خلال رقصات جماعية وعزف إيقاعي على البنادير.', 'imgphp\\b7d6cdd4-715e-4a44-ab76-3c2f404cdb31.jpeg', 1),
(2, 'Les Maîtres de la Ghaita et du Tbal', 'The Masters of Ghaita and Tbal', 'معلمو الغيطة والطبل', 'Ensemble folklorique populaire en tenues traditionnelles, apportant l\'ambiance authentique des célébrations marocaines.', 'Popular folkloric ensemble in traditional attire, bringing the authentic atmosphere of Moroccan celebrations', 'فرقة شعبية فولكلورية بالزي التقليدي، تضفي الأجواء الأصيلة للإحتفالات المغربية.', 'imgphp\\WhatsApp Image 2026-07-28 at 11.41.19 AM.jpeg', 1),
(3, 'L\'Hakawati / Conteur de la Halqa', 'Al-Hakawati / Storyteller of the Halqa', 'الحكواتي / راوي الحلقة', 'Figures majeures de la tradition orale, animant la place publique avec des contes et histoires issus du patrimoine populaire', 'Major figures of oral tradition, bringing the public square to life with tales and stories from popular heritage.', 'شخصيات بارزة في التراث الشفهي، تُحيي الساحة العامة بالحكايات والقصص المستمدة من التراث الشعبي.', 'imgphp\\19d1c769-a6e2-403c-bcf4-327ed4e7aa78.jpeg', 2),
(5, 'Groupe Gnawa', 'Gnawa Group', 'مجموعة كناوة', 'Formation traditionnelle célébrant le patrimoine spirituel marocain au son du Guembri, des Krakebs et des percussions.', 'Traditional ensemble celebrating Moroccan spiritual heritage to the sounds of the Guembri, Krakebs, and percussions.', 'فرقة تقليدية تحتفي بالتراث الروحي المغربي على إيقاعات الهجهوج والقراقب والآلات الإيقاعية.', 'imgphp\\WhatsApp Image 2026-07-28 at 11.41.13 AM.jpeg', 4);

-- --------------------------------------------------------

--
-- Table structure for table `calendrier`
--

CREATE TABLE `calendrier` (
  `id` int(11) NOT NULL,
  `titre` varchar(255) NOT NULL,
  `titre_en` varchar(255) DEFAULT NULL,
  `titre_ar` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `date_event` date NOT NULL,
  `heure_event` time DEFAULT NULL,
  `categorie_id` int(11) DEFAULT NULL,
  `evenement_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `calendrier`
--

INSERT INTO `calendrier` (`id`, `titre`, `titre_en`, `titre_ar`, `image`, `date_event`, `heure_event`, `categorie_id`, `evenement_id`) VALUES
(1, 'projet d\'animation de place Boujloud', 'Boujloud Square Animation Project', 'مشروع تنشيط ساحة بوجلود', 'gallery\\d2460202-3134-4cfc-8bbe-518e10eb2460.png', '2026-03-26', '20:00:00', 3, 1),
(2, 'Soirée Gnawa Fusion', 'Gnawa Fusion Night', 'سهرة كناوة فيوجن', 'imgphp\\WhatsApp Image 2026-07-28 at 11.41.13 AM.jpeg', '2026-08-15', '20:00:00', 2, 2),
(3, 'La Halqa des Conteurs', 'The Storytellers\' Halqa', 'حلقة الحكواتيين', 'imgphp\\WhatsApp Image 2026-07-28 at 11.36.52 AM.jpeg', '2026-08-24', '19:30:00', 4, 3),
(4, 'Fan Zone', 'Fan Zone', 'منطقة المشجعين', 'imgphp\\Capture d\'écran 2026-07-30 221101.png', '2026-06-23', '10:00:00', 3, 5),
(7, 'a Marche Verte et de la Fête de l\'Indépendance', 'Green March and Independence Day Celebration', 'احتفال المسيرة الخضراء وعيد الاستقلال', 'imgphp\\Gemini_Generated_Image_kh27hmkh27hmkh27.png', '2025-11-22', '21:30:00', 4, 6);

-- --------------------------------------------------------

--
-- Table structure for table `categories_artistes`
--

CREATE TABLE `categories_artistes` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `nom_en` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nom_ar` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories_artistes`
--

INSERT INTO `categories_artistes` (`id`, `nom`, `nom_en`, `nom_ar`) VALUES
(1, 'Musiciens', 'Musicians', 'موسيقيون'),
(2, 'Artistes de rue', 'Street performers', 'فنانو الشارع'),
(3, 'Conteurs', 'Storytellers', 'رواة القصص'),
(4, 'Théâtre de rue/Halqa', 'Craftsmen', 'حرفيون'),
(5, 'Danseurs', 'Dancers', 'راقصون');

-- --------------------------------------------------------

--
-- Table structure for table `categories_evenements`
--

CREATE TABLE `categories_evenements` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `nom_en` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nom_ar` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories_evenements`
--

INSERT INTO `categories_evenements` (`id`, `nom`, `nom_en`, `nom_ar`) VALUES
(1, 'Festivals', 'Festivals', 'مهرجانات'),
(2, 'Concerts ', 'Concerts ', 'حفلات موسيقية'),
(3, 'Animations', 'Heritage', 'تراث'),
(4, 'Spectacles', 'Performances', 'عروض فنية');

-- --------------------------------------------------------

--
-- Table structure for table `evenements`
--

CREATE TABLE `evenements` (
  `id` int(11) NOT NULL,
  `titre` varchar(255) NOT NULL,
  `titre_en` varchar(255) DEFAULT NULL,
  `titre_ar` varchar(255) DEFAULT NULL,
  `description` text NOT NULL,
  `description_en` text DEFAULT NULL,
  `description_ar` text DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `categorie_id` int(11) NOT NULL,
  `lieu` varchar(255) DEFAULT NULL,
  `lieu_en` varchar(255) DEFAULT NULL,
  `lieu_arb` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `evenements`
--

INSERT INTO `evenements` (`id`, `titre`, `titre_en`, `titre_ar`, `description`, `description_en`, `description_ar`, `image`, `categorie_id`, `lieu`, `lieu_en`, `lieu_arb`) VALUES
(1, 'projet d\'animation de place Boujloud', 'Boujloud Square Entertainment Project)', 'مشروع تنشيط ساحة بوجلود', 'Organisée par la Commune de Fès, cette manifestation culturelle met en valeur les arts de la Halqa et le patrimoine immatériel à travers des spectacles folkloriques vivants au cœur de la place Boujloud.', 'Organized by the Municipality of Fez, this cultural event highlights the arts of Halqa and intangible heritage through live folkloric performances at the heart of Boujloud Square.', 'تُنظَّم هذه التظاهرة الثقافية من طرف جماعة فاس، وتهدف إلى إبراز فنون الحلقة والتراث غير المادي من خلال عروض فولكلورية حية في قلب ساحة بوجلود.', 'gallery/d2460202-3134-4cfc-8bbe-518e10eb2460.png', 3, 'Place Boujloud', 'ساحة بوجلود', 'Boujloud Square'),
(2, 'Soirée Gnawa Fusion', 'Gnawa Fusion Night', 'سهرة كناوة', '\r\n\r\nLa Soirée Gnawa Fusion est un concert à la Place Boujloud mêlant rythmes traditionnels gnawa (guembri, krakebs) et sonorités modernes pour une expérience culturelle unique à Fès.', 'The Gnawa Fusion Night is a concert at Boujloud Square combining traditional Gnawa rhythms (guembri, krakebs) and modern sounds for a unique cultural experience in Fez.', 'سهرة كناوة فيوجن هي حفل موسيقي بساحة بوجلود يمزج بين الإيقاعات الكناوية التقليدية (الهجهوج والقراقب) والنغمات الحديثة لخوض تجربة ثقافية فريدة في فاس.', 'imgphp\\WhatsApp Image 2026-07-28 at 11.41.13 AM.jpeg', 2, 'place Boujloud ', 'Boujloud Square', 'ساحة بوجلود'),
(3, 'La Halqa des Conteurs', 'The Storytellers\' Halqa', 'حلقة الرواة', 'La Halqa des Conteurs est un spectacle traditionnel de rue où de grands conteurs populaires (Hlayqia) s\'installent en cercle sur la Place Boujloud pour raconter des contes et des histoires captivantes issus du patrimoine oral marocain.', 'The Storytellers\' Halqa is a traditional street performance where renowned folk storytellers (Hlayqia) gather in a circle at Boujloud Square to recount captivating tales and stories from Moroccan oral heritage.', 'حلقة الحكواتيين هي عرض شروعي تقليدي حيث يجتمع كبار الحكواتيين الشعبيين (الحلايقية) في حلقة بساحة بوجلود لسرد حكايات وقصص مشوقة مستمدة من التراث الشفهي المغربي.', 'imgphp\\WhatsApp Image 2026-07-28 at 11.36.52 AM.jpeg', 4, 'place BOujloud ', 'Boujloud Square', 'ساحة بوجلود'),
(5, 'Fan Zone', 'Fan Zone', 'منطقة المشجعين', 'Fan Zone de Boujloud est un espace festif aménagé sur la place avec des écrans géants pour diffuser en direct les grands matchs de football. Elle rassemble les supporters dans une ambiance survoltée, animée par des chants, de la musique et des spectacles avant et après les rencontres.', 'The Boujloud Fan Zone is a festive area set up in the square with giant screens to broadcast major football matches live. It brings supporters together in an electrified atmosphere, featuring chants, music, and shows before and after the matches.', 'منطقة المشجعين بساحة بوجلود هي فضاء احتفالي مجهز بشاشات ضخمة لنقل مباريات كرة القدم الكبرى مباشرة. تجمع المشجعين في أجواء حماسية مميزة، تتخللها أهازيج وموسيقى وعروض قبل وبعد المباريات.', 'imgphp\\Capture d\'écran 2026-07-30 221101.png', 3, 'place Boujloud ', 'Boujloud Square ', 'ساحة بوجلود'),
(6, 'Marche Verte et de la Fête de l\'Indépendance', 'Green March and Independence Day Celebration', 'احتفالية المسيرة الخضراء وعيد الاستقلال', 'Un grand concert artistique organisé par l\'Association Fès Saïss et la Commune de Fès, sous le patronage de la Wilaya de la région Fès-Meknès, avec la participation des artistes Marouane Hajji, Samira Charaf et Hatim Idar', 'A major artistic concert organized by the Fès Saïss Association and the Municipality of Fez, under the patronage of the Wilaya of the Fez-Meknes region, featuring performances by artists Marouane Hajji, Samira Charaf, and Hatim Idar.', 'حفل فني كبير تنظمه جمعية فاس سايس وجماعة فاس، تحت رعاية ولاية جهة فاس مكناس، بمشاركة الفنانين مروان حجي، سميرة شرف، وحاتم إيدار.', 'imgphp\\Gemini_Generated_Image_kh27hmkh27hmkh27.png', 4, 'place Bouljoud', 'Boujloud Square', 'ساحة بوجلود');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `artistes`
--
ALTER TABLE `artistes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `categorie_id` (`categorie_id`);

--
-- Indexes for table `calendrier`
--
ALTER TABLE `calendrier`
  ADD PRIMARY KEY (`id`),
  ADD KEY `categorie_id` (`categorie_id`);

--
-- Indexes for table `categories_artistes`
--
ALTER TABLE `categories_artistes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories_evenements`
--
ALTER TABLE `categories_evenements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `evenements`
--
ALTER TABLE `evenements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `categorie_id` (`categorie_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `artistes`
--
ALTER TABLE `artistes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `calendrier`
--
ALTER TABLE `calendrier`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `categories_artistes`
--
ALTER TABLE `categories_artistes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `categories_evenements`
--
ALTER TABLE `categories_evenements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `evenements`
--
ALTER TABLE `evenements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `artistes`
--
ALTER TABLE `artistes`
  ADD CONSTRAINT `artistes_ibfk_1` FOREIGN KEY (`categorie_id`) REFERENCES `categories_artistes` (`id`);

--
-- Constraints for table `calendrier`
--
ALTER TABLE `calendrier`
  ADD CONSTRAINT `calendrier_ibfk_1` FOREIGN KEY (`categorie_id`) REFERENCES `categories_evenements` (`id`);

--
-- Constraints for table `evenements`
--
ALTER TABLE `evenements`
  ADD CONSTRAINT `evenements_ibfk_1` FOREIGN KEY (`categorie_id`) REFERENCES `categories_evenements` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
