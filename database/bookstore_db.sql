-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: bookstore_db
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `author_awards`
--

DROP TABLE IF EXISTS `author_awards`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `author_awards` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `author_id` int(11) NOT NULL,
  `award_name` varchar(255) NOT NULL,
  `year` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `author_id` (`author_id`),
  CONSTRAINT `author_awards_ibfk_1` FOREIGN KEY (`author_id`) REFERENCES `authors` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=88 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `author_awards`
--

LOCK TABLES `author_awards` WRITE;
/*!40000 ALTER TABLE `author_awards` DISABLE KEYS */;
INSERT INTO `author_awards` VALUES (3,14,'Giải thưởng Văn học ASEAN',NULL),(4,14,'Nhà văn được yêu thích nhất nhiều năm liền',NULL),(5,14,'Tác phẩm “Mắt biếc” chuyển thể thành phim đạt doanh thu cao',NULL),(6,15,'Giải thưởng Hồ Chí Minh về Văn học Nghệ thuật',NULL),(7,15,'Tác phẩm tiêu biểu: Chí Phèo, Lão Hạc',NULL),(8,16,'Giải thưởng Hồ Chí Minh',NULL),(9,16,'Tác phẩm nổi tiếng: Dế Mèn phiêu lưu ký',NULL),(10,17,'Danh nhân văn hóa thế giới (UNESCO công nhận)',NULL),(11,17,'Tác phẩm bất hủ: Truyện Kiều',NULL),(12,18,'Giải thưởng Hồ Chí Minh',NULL),(13,18,'Tác phẩm tiêu biểu: Thơ thơ, Gửi hương cho gió',NULL),(14,19,'Nhà thơ lớn của phong trào Thơ Mới',NULL),(15,19,'Tác phẩm nổi bật: Đau thương',NULL),(16,20,'Danh nhân văn hóa thế giới (UNESCO)',NULL),(17,20,'Tác phẩm: Lục Vân Tiên',NULL),(20,21,'Giải thưởng Hồ Chí Minh',NULL),(21,21,'Tác phẩm: Chiếc lược ngà',NULL),(22,22,'Nhà văn hiện thực phê phán tiêu biểu',NULL),(23,22,'Tác phẩm: Số đỏ',NULL),(24,23,'Giải thưởng Nhà nước về Văn học Nghệ thuật',NULL),(25,24,'Giải thưởng Văn học ASEAN (2010)',NULL),(26,24,'Nhiều năm liền là nhà văn có sách bán chạy nhất Việt Nam',NULL),(27,24,'Tác phẩm được chuyển thể thành phim điện ảnh: Mắt biếc, Tôi thấy hoa vàng trên cỏ xanh, Cô gái đến từ hôm qua',NULL),(28,24,'Được đánh giá là biểu tượng của văn học thiếu nhi Việt Nam hiện đại',NULL),(32,5,'Giải thưởng Văn học ASEAN',NULL),(33,5,'Tác phẩm nổi tiếng: Cánh đồng bất tận',NULL),(34,26,'Giải thưởng Hội Nhà văn Việt Nam',NULL),(35,26,'Tác phẩm nổi tiếng: Nỗi buồn chiến tranh',NULL),(36,26,'Tác phẩm được dịch ra nhiều thứ tiếng, gây tiếng vang quốc tế',NULL),(37,27,'Giải thưởng Hồ Chí Minh về Văn học – Nghệ thuật',NULL),(38,27,'Tác phẩm tiêu biểu: Mùa lá rụng trong vườn, Đám cưới không có giấy giá thú',NULL),(39,28,'Giải thưởng Nhà nước về Văn học – Nghệ thuật',NULL),(40,28,'Tác phẩm nổi tiếng: Những ngôi sao xa xôi',NULL),(41,28,'Là một trong những nhà văn nữ tiêu biểu của văn học Việt Nam hiện đại',NULL),(42,29,'Giải thưởng Hồ Chí Minh về Văn học – Nghệ thuật',NULL),(43,29,'Tác phẩm tiêu biểu: Điêu tàn, Ánh sáng và phù sa',NULL),(44,30,'Giải thưởng Hồ Chí Minh về Văn học – Nghệ thuật',NULL),(45,30,'Tác phẩm tiêu biểu: Lửa thiêng, Trời mỗi ngày lại sáng',NULL),(46,31,'Giải thưởng Nhà nước về Văn học – Nghệ thuật',NULL),(47,31,'Tác phẩm tiêu biểu: Mặt đường khát vọng',NULL),(48,32,'Giải thưởng Nhà nước về Văn học – Nghệ thuật',NULL),(49,32,'Tác phẩm tiêu biểu: Góc sân và khoảng trời',NULL),(50,33,'Giải thưởng Hồ Chí Minh về Văn học – Nghệ thuật',NULL),(51,33,'Tác phẩm nổi tiếng: Bài thơ về tiểu đội xe không kính',NULL),(52,34,'Giải thưởng Nhà nước về Văn học – Nghệ thuật',NULL),(53,34,'Tác phẩm tiêu biểu: Đất nước đứng lên, Rừng xà nu',NULL),(54,11,'Được ghi nhận là nhà văn có số lượng sách bán chạy nhất mọi thời đại, chỉ đứng sau Kinh Thánh và Shakespeare',NULL),(55,11,'Tổng số bản in ước tính hơn 2 tỷ bản trên toàn cầu',NULL),(56,11,'Được phong tước Dame Commander of the Order of the British Empire (DBE) năm 1971',NULL),(57,3,'Tác giả cuốn sách kinh điển Đắc nhân tâm (How to Win Friends and Influence People)',NULL),(58,3,'Sách được dịch ra hàng chục ngôn ngữ và bán hàng chục triệu bản trên toàn thế giới',NULL),(59,3,'Sáng lập Dale Carnegie Training, tổ chức đào tạo kỹ năng mềm hoạt động toàn cầu',NULL),(60,3,'Có ảnh hưởng sâu rộng đến lĩnh vực phát triển bản thân và kỹ năng giao tiếp hiện đại',NULL),(61,4,'Giải Nobel Kinh tế năm 2002 (trao chung với Vernon L. Smith)',NULL),(62,4,'Đồng tác giả của lý thuyết triển vọng (Prospect Theory)',NULL),(63,4,'Tác giả cuốn sách nổi tiếng Thinking, Fast and Slow (Tư duy nhanh và chậm)',NULL),(64,4,'Được xem là một trong những học giả có ảnh hưởng nhất thế kỷ XX–XXI trong lĩnh vực kinh tế học hành vi',NULL),(65,8,'Giải Franz Kafka (2006)',NULL),(66,8,'Giải Jerusalem Prize (2009)',NULL),(67,8,'Giải Hans Christian Andersen Literature Award (2016)',NULL),(68,8,'Tác giả nhiều tác phẩm nổi tiếng: Rừng Na Uy, Kafka bên bờ biển, 1Q84',NULL),(69,8,'Sách được dịch ra hơn 50 ngôn ngữ và có lượng độc giả đông đảo trên toàn thế giới',NULL),(70,9,'Tác giả bộ sách Harry Potter với hơn 500 triệu bản được bán ra trên toàn thế giới',NULL),(71,9,'Sách được dịch ra hơn 80 ngôn ngữ',NULL),(72,9,'Nhận Huân chương Đế quốc Anh (OBE) vì những đóng góp cho văn học',NULL),(73,9,'Nhiều tác phẩm được chuyển thể thành loạt phim điện ảnh nổi tiếng toàn cầu',NULL),(74,9,'Được xếp vào danh sách những nhà văn có ảnh hưởng lớn nhất thế giới đương đại',NULL),(75,2,'Tác giả cuốn sách bán chạy toàn cầu Atomic Habits (Thói quen nguyên tử)',NULL),(76,2,'Sách được dịch ra hơn 50 ngôn ngữ và bán hàng chục triệu bản trên toàn thế giới',NULL),(77,2,'Diễn giả cho nhiều tập đoàn, tổ chức và đội thể thao chuyên nghiệp',NULL),(78,2,'Được xem là một trong những tác giả có ảnh hưởng lớn trong lĩnh vực phát triển bản thân hiện đại',NULL),(79,1,'Tác giả tiểu thuyết nổi tiếng The Alchemist (Nhà giả kim)',NULL),(80,1,'Sách được dịch ra hơn 80 ngôn ngữ và bán hàng trăm triệu bản trên toàn thế giới',NULL),(81,1,'Thành viên Viện Hàn lâm Văn học Brazil',NULL),(82,1,'Nhận nhiều giải thưởng văn học quốc tế và được xem là một trong những nhà văn có ảnh hưởng nhất thế giới đương đại',NULL),(83,10,'Tác giả của hơn 60 tiểu thuyết và hàng trăm truyện ngắn',NULL),(84,10,'Nhiều tác phẩm nổi tiếng: It, The Shining, Carrie, Misery',NULL),(85,10,'Nhiều tác phẩm được chuyển thể thành phim điện ảnh và truyền hình nổi tiếng',NULL),(86,10,'Nhận Huân chương National Medal of Arts (Mỹ)',NULL),(87,10,'Được xem là “ông hoàng truyện kinh dị” của văn học hiện đại',NULL);
/*!40000 ALTER TABLE `author_awards` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `authors`
--

DROP TABLE IF EXISTS `authors`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `authors` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `nationality` varchar(100) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `expertise` varchar(100) DEFAULT 'Tác giả',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=35 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `authors`
--

LOCK TABLES `authors` WRITE;
/*!40000 ALTER TABLE `authors` DISABLE KEYS */;
INSERT INTO `authors` VALUES (1,'Paulo Coelho','Brazil','Paulo Coelho sinh ngày 24 tháng 8 năm 1947 tại Rio de Janeiro, Brazil. Ông là tiểu thuyết gia nổi tiếng thế giới với phong cách viết giàu tính triết lý, tâm linh và truyền cảm hứng sống. Trước khi thành công trong sự nghiệp văn chương, Paulo Coelho từng trải qua nhiều biến cố trong cuộc sống, từ việc theo đuổi âm nhạc, viết lời bài hát cho đến những chuyến hành hương dài ngày. Những trải nghiệm cá nhân sâu sắc này đã trở thành nguồn cảm hứng chủ đạo trong các tác phẩm của ông, giúp sách của ông chạm đến trái tim hàng triệu độc giả trên toàn cầu.','uploads/authors/1766515293_5234.jpg','2025-12-16 14:51:42','Tác giả'),(2,'James Clear','Mỹ','James Clear là tác giả, diễn giả và nhà nghiên cứu về thói quen, hành vi con người và hiệu suất cá nhân. Ông được biết đến rộng rãi nhờ cách tiếp cận khoa học, thực tiễn trong việc giải thích cách con người hình thành thói quen tốt và loại bỏ thói quen xấu. Trước khi nổi tiếng với vai trò tác giả, James Clear từng viết blog về phát triển bản thân và nhanh chóng thu hút hàng triệu độc giả nhờ nội dung súc tích, dễ hiểu và có tính ứng dụng cao. Văn phong của ông mạch lạc, logic, tập trung vào những thay đổi nhỏ nhưng mang lại hiệu quả lâu dài.','uploads/authors/1766515237_Screen-Shot-2018-10-14-at-4.04.41-PM.png','2025-12-16 14:51:42','Tác giả'),(3,'Dale Carnegie','Mỹ','Dale Carnegie sinh ngày 24 tháng 11 năm 1888 tại Missouri, Hoa Kỳ. Ông là nhà văn, diễn giả và chuyên gia phát triển bản thân nổi tiếng, được biết đến rộng rãi nhờ các tác phẩm về nghệ thuật giao tiếp, lãnh đạo và tạo ảnh hưởng tích cực đến con người. Từ xuất thân nghèo khó, Dale Carnegie đã vươn lên bằng con đường tự học và giảng dạy kỹ năng mềm, sau đó sáng lập các khóa huấn luyện giao tiếp nổi tiếng mang tên ông. Văn phong của ông rõ ràng, thực tế, dễ áp dụng vào đời sống và công việc.','uploads/authors/1766514982_Dale_Carnegie.jpg','2025-12-16 14:51:42','Tác giả'),(4,'Daniel Kahneman','Israel - Mỹ','Daniel Kahneman sinh ngày 5 tháng 3 năm 1934, là nhà tâm lý học và học giả nổi tiếng thế giới trong lĩnh vực tâm lý học nhận thức và kinh tế học hành vi. Ông được biết đến rộng rãi nhờ các nghiên cứu về cách con người suy nghĩ, đưa ra quyết định và những sai lệch trong phán đoán. Dù không phải là nhà kinh tế học theo đào tạo truyền thống, các công trình của ông đã tạo ảnh hưởng sâu rộng đến kinh tế học hiện đại, quản trị, tài chính và khoa học hành vi. Văn phong và tư duy của ông rõ ràng, khoa học, kết hợp chặt chẽ giữa lý thuyết và thực tiễn.','uploads/authors/1766515037_kahneman-13673-content-portrait-mobile-tiny.webp','2025-12-16 14:51:42','Tác giả'),(5,'Nguyễn Ngọc Tư','Việt Nam','Nguyễn Ngọc Tư là nhà văn nữ tiêu biểu của văn học đương đại Việt Nam. Văn chương của bà mang đậm chất Nam Bộ, giản dị, giàu cảm xúc và tính nhân văn.','uploads/authors/1766514421_OIP.jpg','2025-12-16 15:54:46','Tác giả'),(8,'Haruki Murakami','Nhật Bản','Haruki Murakami sinh ngày 12 tháng 1 năm 1949 tại Kyoto, Nhật Bản. Ông là tiểu thuyết gia và nhà văn đương đại nổi tiếng thế giới, được biết đến với phong cách viết độc đáo kết hợp giữa hiện thực và yếu tố siêu thực. Các tác phẩm của Murakami thường khai thác chiều sâu nội tâm con người, sự cô đơn, ký ức và những khoảng trống tinh thần trong xã hội hiện đại. Văn phong của ông giản dị nhưng giàu hình ảnh, giàu tính biểu tượng và mang dấu ấn rất riêng, khó nhầm lẫn với bất kỳ tác giả nào khác.','uploads/authors/1766515095_yS_GpioP8qmDwSe7FAVaAl8l-b28_L3at4a2XxDgSk1--0rHw9hramU1EPjkCX5-MGSA82HZT6gq9LFRyad-sbt0ydGQ9M9OLEydx9k4R9cWMecTV7Y-vjl0TT8f37XxYmdz8K81scVDAVeFrqK3vw.jpg','2025-12-16 15:54:46','Tác giả'),(9,'J.K. Rowling','Anh','J.K. Rowling sinh ngày 31 tháng 7 năm 1965 tại Yate, Anh. Bà là nhà văn nổi tiếng toàn cầu, được biết đến nhiều nhất với bộ tiểu thuyết giả tưởng Harry Potter. Trước khi thành công, J.K. Rowling từng trải qua giai đoạn khó khăn về tài chính, điều này đã góp phần hình thành nghị lực và cảm hứng sáng tác của bà. Với trí tưởng tượng phong phú, khả năng xây dựng thế giới kỳ ảo chặt chẽ cùng các nhân vật có chiều sâu, bà đã tạo nên một trong những hiện tượng văn học lớn nhất của thế kỷ XXI.','uploads/authors/1766515156_RTR398GH.avif','2025-12-16 15:54:46','Tác giả'),(10,'Stephen King','Mỹ','Stephen King sinh ngày 21 tháng 9 năm 1947 tại bang Maine, Hoa Kỳ. Ông là một trong những nhà văn đương đại nổi tiếng và thành công nhất thế giới, đặc biệt trong thể loại kinh dị, giả tưởng và ly kỳ. Sự nghiệp của Stephen King bắt đầu từ những năm 1970 và nhanh chóng tạo được dấu ấn mạnh mẽ nhờ khả năng kể chuyện cuốn hút, xây dựng không khí căng thẳng và khai thác nỗi sợ tâm lý của con người. Văn phong của ông gần gũi, giàu hình ảnh và có chiều sâu, khiến người đọc dễ dàng bị cuốn vào thế giới truyện đầy ám ảnh nhưng cũng rất nhân văn.','uploads/authors/1766515349_YhveDciTFGGKiDTjA3LMRQIN2NE3DRD4WLrBo44x5qDT3bDmXODkx6EM0RUBbesvUWCKWSv00o_bfMei0GOMIHQyEc4BXW3JoBvKA5mOt1PgQPMHjKn60UIUkVqxV6EGo6mY3ak5cx9e6Ez92YuS1w.jpg','2025-12-16 15:54:46','Tác giả'),(11,'Agatha Christie','Anh','Agatha Christie sinh ngày 15 tháng 9 năm 1890 tại Torquay, Devon, Vương quốc Anh. Bà là một trong những nhà văn trinh thám nổi tiếng và có ảnh hưởng lớn nhất trong lịch sử văn học thế giới. Agatha Christie bắt đầu sự nghiệp sáng tác vào đầu thế kỷ XX và nhanh chóng tạo dựng tên tuổi nhờ khả năng xây dựng cốt truyện chặt chẽ, tình tiết bất ngờ và nghệ thuật đánh lạc hướng độc giả vô cùng tinh tế.\r\n\r\nBà là “mẹ đẻ” của hai nhân vật thám tử kinh điển: Hercule Poirot – thám tử người Bỉ với trí tuệ sắc sảo và phong thái lịch lãm, và Miss Marple – một bà lão thông minh với khả năng suy luận đáng kinh ngạc. Các tác phẩm của Agatha Christie thường xoay quanh những vụ án giết người bí ẩn, diễn ra trong không gian kín như biệt thự, tàu hỏa, hòn đảo, nơi mà mọi nhân vật đều có thể là nghi phạm.\r\n\r\nTrong suốt sự nghiệp, Agatha Christie đã viết 66 tiểu thuyết trinh thám, hơn 150 truyện ngắn, cùng nhiều vở kịch sân khấu nổi tiếng. Văn phong của bà dễ đọc, lôi cuốn, phù hợp với nhiều tầng lớp độc giả, từ người mới bắt đầu đọc sách cho đến những người yêu thích thể loại suy luận phức tạp. Cho đến nay, sách của Agatha Christie vẫn liên tục được tái bản, dịch ra hơn 100 ngôn ngữ và được chuyển thể thành phim điện ảnh, truyền hình và sân khấu trên toàn thế giới.','uploads/authors/1766514897_y-S0FsrhCn9MaVYsOL8K6VYopbZPgFaljVHKaA2XnSQ3dP7vZRAU_lxSGQmoyfNkiOkDiGjEXYcw1hlXHZ-ASFJHNpV1EN8HwgoCaRsxKplCQRGxLpQa42h5YiIaiao63vRtDRfLH_w8uGWEicgidg.jpg','2025-12-16 15:54:46','Tác giả'),(14,'Nguyễn Nhật Ánh','Việt Nam','Nguyễn Nhật Ánh là nhà văn nổi tiếng chuyên viết cho thiếu nhi và thanh thiếu niên. Ông sinh năm 1955 tại Quảng Nam, từng là phóng viên báo Tuổi Trẻ. Tác phẩm của ông mang phong cách nhẹ nhàng, trong sáng, gắn liền với ký ức học trò và tuổi thơ Việt Nam. Nhiều tác phẩm được tái bản liên tục và chuyển thể thành phim điện ảnh ăn khách.','uploads/authors/1766513438_1766247655_nxbtre_thumb_30552016_085555.jpg','2025-12-23 18:10:38','Tác giả'),(15,'Nam Cao','Việt Nam','Nam Cao là nhà văn hiện thực xuất sắc trước Cách mạng Tháng Tám. Ông sinh năm 1917 tại Hà Nam, nổi tiếng với việc phản ánh chân thực cuộc sống nghèo khổ của nông dân và trí thức tiểu tư sản. Văn phong sâu sắc, nhân văn, giàu giá trị tư tưởng.','uploads/authors/1766513499_1766247917_Portrait_of_Nam_Cao.png','2025-12-23 18:11:39','Tác giả'),(16,'Tô Hoài','Việt Nam','Tô Hoài sinh năm 1920, là nhà văn lớn của nền văn học hiện đại Việt Nam. Ông có vốn sống phong phú, từng gắn bó lâu dài với vùng Tây Bắc. Văn phong giản dị, sinh động, gần gũi với thiếu nhi và người lao động.','uploads/authors/1766513545_1766413671_400px-Nhavan_tô_hoài.jpg','2025-12-23 18:12:25','Tác giả'),(17,'Nguyễn Du','Việt Nam','Nguyễn Du là đại thi hào dân tộc, sinh năm 1765. Ông để lại dấu ấn sâu sắc trong lịch sử văn học Việt Nam với tư tưởng nhân đạo sâu sắc và tài năng ngôn ngữ bậc thầy. Tác phẩm của ông có tầm ảnh hưởng vượt thời gian.','uploads/authors/1766513591_1766413845_375px-Tượng_đài_cụ_Nguyễn_Du.jpg','2025-12-23 18:13:11','Tác giả'),(18,'Xuân Diệu','Việt Nam','Xuân Diệu là nhà thơ tiêu biểu của phong trào Thơ Mới. Ông được mệnh danh là “ông hoàng thơ tình”, với cảm xúc mãnh liệt, say đắm và giàu sức sống.','uploads/authors/1766513653_1766413638_Xuandieupoet.jpg','2025-12-23 18:14:13','Tác giả'),(19,'Hàn Mặc Tử','Việt Nam','Hàn Mặc Tử là nhà thơ tài hoa nhưng đoản mệnh. Thơ ông giàu cảm xúc, mang màu sắc siêu thực, đau thương nhưng rất sáng tạo.','uploads/authors/1766513707_Hanmactu.jpg','2025-12-23 18:15:07','Tác giả'),(20,'Nguyễn Đình Chiểu','Việt Nam','Nguyễn Đình Chiểu là nhà thơ yêu nước tiêu biểu thế kỷ XIX. Dù bị mù, ông vẫn dùng văn chương làm vũ khí tinh thần chống xâm lược.','uploads/authors/1766513800_Chân_dung_Nguyễn_Đình_Chiểu.jpg','2025-12-23 18:16:40','Tác giả'),(21,'Nguyễn Quang Sáng','Việt Nam','Nguyễn Quang Sáng là nhà văn chuyên viết về chiến tranh và con người Nam Bộ với giọng văn mộc mạc, chân thật.','uploads/authors/1766513854_Nguyễn_Quang_Sáng.jpg','2025-12-23 18:17:15','Tác giả'),(22,'Vũ Trọng Phụng','Việt Nam','Vũ Trọng Phụng nổi tiếng với lối văn trào phúng sắc bén, phản ánh xã hội Việt Nam trước Cách mạng một cách thẳng thắn và gai góc.','uploads/authors/1766513946_photo-1749752519906-17497525206072098735893.webp','2025-12-23 18:19:06','Tác giả'),(23,'Nguyễn Huy Thiệp','Việt Nam','Nguyễn Huy Thiệp là cây bút đổi mới văn học Việt Nam sau 1975, với lối viết sắc sảo, phản biện mạnh mẽ.','uploads/authors/1766513992_portrait-nguyen-huy-thiep.jpg','2025-12-23 18:19:52','Tác giả'),(24,'Nguyễn Nhật Ánh','Việt Nam','Nguyễn Nhật Ánh sinh năm 1955 tại huyện Thăng Bình, tỉnh Quảng Nam. Ông là một trong những nhà văn đương đại nổi tiếng và có số lượng độc giả đông đảo nhất Việt Nam, đặc biệt trong lĩnh vực văn học thiếu nhi và thanh thiếu niên. Trước khi trở thành nhà văn chuyên nghiệp, ông từng là giáo viên và phóng viên báo Tuổi Trẻ. Văn phong của Nguyễn Nhật Ánh nhẹ nhàng, trong sáng, giàu cảm xúc, thường xoay quanh tuổi học trò, tình bạn, gia đình và những ký ức tuổi thơ rất gần gũi với người Việt.','uploads/authors/1766514140_nguyen-nhat-anh-1-1642147020-8611-1642148269.webp','2025-12-23 18:22:20','Tác giả'),(26,'Bảo Ninh','Việt Nam','Bảo Ninh sinh năm 1952 tại Hà Nội, là nhà văn trưởng thành từ chiến tranh chống Mỹ. Ông từng trực tiếp tham gia chiến đấu, vì vậy các tác phẩm của ông mang đậm dấu ấn trải nghiệm cá nhân, phản ánh chiến tranh từ góc nhìn nhân bản, đau thương và đầy suy tư. Văn phong của Bảo Ninh sâu lắng, giàu triết lý, không tô hồng chiến tranh mà tập trung vào số phận con người sau mất mát.','uploads/authors/1766514516_PZRxMNHmWTpiIGqQUIRMKEPGrARHdmWGJi-PmQl2D-3oxM-8gsnreUDDwQ_4KJ6yFDWvlN9bLkeN1xvelv_sWm0jSUrJdUHE3uLpM8YbPOCnkm8fYUsS7NimHf6_uX117Y6MKKzkjJNM9MKI0_Cwow.jpg','2025-12-23 18:28:36','Tác giả'),(27,'Ma Văn Kháng','Việt Nam','Ma Văn Kháng sinh năm 1936 tại Hà Nội, là nhà văn nổi bật trong nền văn học Việt Nam hiện đại. Ông có thời gian dài công tác tại vùng núi phía Bắc, từ đó tích lũy vốn sống phong phú để đưa vào các sáng tác phản ánh đời sống đồng bào dân tộc thiểu số và xã hội thời kỳ đổi mới. Văn chương của ông chân thực, giàu chất hiện thực và nhân văn.','uploads/authors/1766514549_Nha-van-Ma-Van-Khang.png','2025-12-23 18:29:09','Tác giả'),(28,'Lê Minh Khuê','Việt Nam','Lê Minh Khuê sinh năm 1949 tại Thanh Hóa, là nhà văn nữ trưởng thành trong thời kỳ chiến tranh chống Mỹ. Bà từng là thanh niên xung phong trên tuyến đường Trường Sơn, điều này ảnh hưởng sâu sắc đến nội dung sáng tác. Văn phong của bà nhẹ nhàng, tinh tế nhưng ẩn chứa chiều sâu cảm xúc và suy ngẫm về thân phận con người.','uploads/authors/1766514587_Le_Minh_Khue2.jpg','2025-12-23 18:29:47','Tác giả'),(29,'Chế Lan Viên','Việt Nam','Chế Lan Viên sinh năm 1920, là nhà thơ lớn của phong trào Thơ Mới và sau này là thơ cách mạng. Thơ ông nổi bật với chiều sâu trí tuệ, tư duy triết học và khả năng sáng tạo hình ảnh độc đáo. Ông không ngừng đổi mới phong cách sáng tác, để lại dấu ấn sâu sắc trong nhiều giai đoạn văn học.','uploads/authors/1766514625_Zp6UvG3S4m5GWy85eqtMy8RQx-e2hAT7sL8lrB3_murDa1-1CSv2pj6I4BCS70or7stClHzD0XjrAXSYsNI9tJT827TCSovFMEacOF62ydvZTOnfNJqALyLILxkD9VZ_SdMziI6ze1olL0lVnZEE2w.jpg','2025-12-23 18:30:25','Tác giả'),(30,'Huy Cận','Việt Nam','Huy Cận sinh năm 1919, là nhà thơ nổi tiếng của phong trào Thơ Mới. Thơ ông mang vẻ đẹp trầm lắng, sâu sắc, thể hiện nỗi buồn nhân sinh và tình yêu quê hương đất nước. Sau Cách mạng Tháng Tám, thơ Huy Cận chuyển sang hướng lạc quan, gắn bó với đời sống cách mạng.','uploads/authors/1766514669_Nhà_thơ_Huy_Cận.jpg','2025-12-23 18:31:09','Tác giả'),(31,'Nguyễn Khoa Điềm','Việt Nam','Nguyễn Khoa Điềm sinh năm 1943 tại Thừa Thiên Huế, là nhà thơ trưởng thành trong kháng chiến chống Mỹ. Thơ ông mang đậm tinh thần yêu nước, gắn bó với nhân dân và lịch sử dân tộc. Giọng thơ trữ tình – chính luận kết hợp hài hòa, giàu suy tư và chiều sâu văn hóa.','uploads/authors/1766514704_Nguyễn_Khoa_Điềm.jpg','2025-12-23 18:31:44','Tác giả'),(32,'Trần Đăng Khoa','Việt Nam','Trần Đăng Khoa sinh năm 1958 tại Hải Dương, được mệnh danh là “thần đồng thơ” của Việt Nam. Ông bắt đầu sáng tác từ rất sớm với những bài thơ giàu hình ảnh, trong sáng, phản ánh đời sống làng quê và tuổi thơ Việt Nam. Sau này, ông tiếp tục hoạt động văn học và báo chí với nhiều đóng góp quan trọng.','uploads/authors/1766514736_chan-dung-nha-tho-tran-dang-khoa-1430155371700.jpg','2025-12-23 18:32:16','Tác giả'),(33,'Phạm Tiến Duật','Việt Nam','Phạm Tiến Duật sinh năm 1941, là nhà thơ tiêu biểu của thế hệ chống Mỹ. Thơ ông mang giọng điệu trẻ trung, sôi nổi, phản ánh tinh thần lạc quan và ý chí chiến đấu của người lính Trường Sơn. Ông góp phần làm mới thơ ca chiến tranh Việt Nam.','uploads/authors/1766514775_Phamtienduat.jpg','2025-12-23 18:32:55','Tác giả'),(34,'Nguyên Ngọc','Việt Nam','Nguyên Ngọc sinh năm 1932, là nhà văn, nhà báo và nhà nghiên cứu văn hóa. Ông nổi tiếng với các tác phẩm viết về Tây Nguyên, phản ánh đời sống, văn hóa và tinh thần đấu tranh của đồng bào các dân tộc thiểu số. Văn chương của ông giàu chất sử thi và nhân văn.','uploads/authors/1766514812_NguyenNgocTu_SGRb.jpg','2025-12-23 18:33:32','Tác giả');
/*!40000 ALTER TABLE `authors` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `banners`
--

DROP TABLE IF EXISTS `banners`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `banners` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `link` varchar(255) DEFAULT NULL,
  `position` enum('home_slider','sidebar','popup') DEFAULT 'home_slider',
  `status` enum('active','hidden') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `banners`
--

LOCK TABLES `banners` WRITE;
/*!40000 ALTER TABLE `banners` DISABLE KEYS */;
INSERT INTO `banners` VALUES (4,'TUẦN LỄ SÁCH TRI THỨC','uploads/banners/1766547800_13-3-1.jpg','#','home_slider','active','2025-12-17 07:20:38'),(5,'FREESHIP TOÀN QUỐC – ĐỌC SÁCH KHÔNG LO PHÍ SHIP','uploads/banners/1766548002_2023_11_3_638346181356369639_shipper.webp','#','sidebar','active','2025-12-17 07:20:38'),(6,'TUỔI THƠ RỰC RỠ','uploads/banners/1766548113_doc_sach_giup_tre_giam_c_ONMS.webp','#','popup','active','2025-12-17 07:20:38'),(7,'test','uploads/banners/1765969449_Screenshot 2024-11-06 045255.png','test','home_slider','','2025-12-17 11:04:09');
/*!40000 ALTER TABLE `banners` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `books`
--

DROP TABLE IF EXISTS `books`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `books` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `isbn` varchar(20) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `original_price` decimal(10,2) DEFAULT NULL,
  `stock_quantity` int(11) DEFAULT 0,
  `description` text DEFAULT NULL,
  `publication_year` int(11) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `gallery` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`gallery`)),
  `is_active` tinyint(1) DEFAULT 1,
  `is_featured` tinyint(1) DEFAULT 0,
  `category_id` int(11) DEFAULT NULL,
  `author_id` int(11) DEFAULT NULL,
  `publisher_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `literary_style` varchar(255) DEFAULT 'Hấp dẫn, lôi cuốn',
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  UNIQUE KEY `isbn` (`isbn`),
  KEY `category_id` (`category_id`),
  KEY `author_id` (`author_id`),
  KEY `publisher_id` (`publisher_id`),
  CONSTRAINT `books_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  CONSTRAINT `books_ibfk_2` FOREIGN KEY (`author_id`) REFERENCES `authors` (`id`) ON DELETE SET NULL,
  CONSTRAINT `books_ibfk_3` FOREIGN KEY (`publisher_id`) REFERENCES `publishers` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=125 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `books`
--

LOCK TABLES `books` WRITE;
/*!40000 ALTER TABLE `books` DISABLE KEYS */;
INSERT INTO `books` VALUES (5,'Mắt Biếc','mat-biec','VN-001',110000.00,130000.00,50,'Mắt Biếc là một trong những tác phẩm tiêu biểu và được yêu thích nhất của Nguyễn Nhật Ánh. Câu chuyện xoay quanh mối tình đơn phương trong trẻo nhưng day dứt của Ngạn dành cho Hà Lan – cô bạn có đôi mắt biếc đẹp và buồn. Tác phẩm khắc họa tinh tế những rung động đầu đời, tình yêu quê hương, tình bạn và nỗi cô đơn của con người khi trưởng thành. Với văn phong nhẹ nhàng, sâu lắng, Mắt Biếc chạm đến cảm xúc của nhiều thế hệ độc giả.',2019,'uploads/books/1766549410_11273677.jpg',NULL,1,0,1,14,1,'2025-12-16 15:55:50','2025-12-24 04:10:10','Lãng mạn, đượm buồn và đầy hoài niệm'),(6,'Cánh Đồng Bất Tận','canh-dong-bat-tan','VN-002',85000.00,100000.00,30,'Tập truyện ngắn nổi tiếng nhất của Nguyễn Ngọc Tư.',2010,'https://cdn0.fahasa.com/media/catalog/product/i/m/image_195509_1_36793.jpg',NULL,1,0,1,1,1,'2025-12-16 15:55:50','2025-12-16 15:55:50','Hấp dẫn, lôi cuốn'),(7,'Dế Mèn Phiêu Lưu Ký','de-men-phieu-luu-ky','VN-003',60000.00,70000.00,100,'Dế Mèn Phiêu Lưu Ký là tác phẩm kinh điển của văn học thiếu nhi Việt Nam, kể về hành trình trưởng thành của chú Dế Mèn thông qua những chuyến phiêu lưu đầy thử thách. Từ một chú dế kiêu căng, bồng bột, Dế Mèn dần học được bài học về tình bạn, lòng nhân ái, tinh thần trách nhiệm và sự cảm thông với người khác. Với giọng văn sinh động, giàu hình ảnh và ý nghĩa giáo dục sâu sắc, cuốn sách không chỉ dành cho thiếu nhi mà còn để lại nhiều suy ngẫm cho người lớn.',2020,'uploads/books/1766549473_de-men-phieu-luu-ky.jpg',NULL,1,0,10,16,5,'2025-12-16 15:55:50','2025-12-24 04:11:13','Hấp dẫn, lôi cuốn'),(8,'Số Đỏ','so-do','VN-004',90000.00,120000.00,25,'Số Đỏ là tiểu thuyết trào phúng nổi tiếng của Vũ Trọng Phụng, phản ánh sắc bén xã hội Việt Nam thời kỳ trước Cách mạng. Tác phẩm xoay quanh nhân vật Xuân Tóc Đỏ – một kẻ vô học nhưng nhờ những tình huống trớ trêu lại trở thành “người hùng” của xã hội thượng lưu nửa mùa. Bằng giọng văn châm biếm sâu cay, Số Đỏ phơi bày sự giả dối, lố lăng và những nghịch lý của xã hội đương thời, đồng thời mang giá trị hiện thực và nhân văn bền vững theo thời gian.',2018,'uploads/books/1766549543_s_-b1.webp',NULL,1,0,1,22,3,'2025-12-16 15:55:50','2025-12-24 04:12:23','Hấp dẫn, lôi cuốn'),(9,'Tuổi Trẻ Đáng Giá Bao Nhiêu','tuoi-tre-dang-gia-bao-nhieu','VN-005',79000.00,99000.00,200,'Tuổi Trẻ Đáng Giá Bao Nhiêu? là cuốn sách truyền cảm hứng dành cho người trẻ trên hành trình học tập, làm việc và khám phá bản thân. Tác phẩm chia sẻ những trải nghiệm thực tế về việc đọc sách, học ngoại ngữ, du lịch, phát triển tư duy và xây dựng lối sống chủ động. Với văn phong gần gũi, chân thành và dễ áp dụng, cuốn sách giúp người đọc hiểu rằng tuổi trẻ là quãng thời gian quý giá cần được đầu tư đúng cách để tạo nền tảng vững chắc cho tương lai.',2021,'uploads/books/1766549667_32521178.jpg',NULL,1,0,2,1,3,'2025-12-16 15:55:50','2025-12-24 04:14:27','Hấp dẫn, lôi cuốn'),(10,'Nhà Giả Kim (Bản Tiếng Việt)','nha-gia-kim-vn','VN-006',115000.00,125000.00,150,'Câu chuyện truyền cảm hứng về hành trình theo đuổi ước mơ của cậu bé chăn cừu Santiago. Cuốn sách mang đậm triết lý sống, khuyến khích con người lắng nghe trái tim và tin vào số phận của chính mình.',2020,'uploads/books/1766516017_images (1).jpg',NULL,1,0,1,1,2,'2025-12-16 15:55:50','2025-12-24 04:12:50','Hấp dẫn, lôi cuốn'),(11,'Cho Tôi Xin Một Vé Đi Tuổi Thơ','cho-toi-xin-mot-ve-di-tuoi-tho','VN-007',88000.00,110000.00,80,'Cho Tôi Xin Một Vé Đi Tuổi Thơ là tác phẩm giàu cảm xúc của Nguyễn Nhật Ánh, đưa người đọc trở về với thế giới hồn nhiên, trong trẻo của tuổi thơ. Qua góc nhìn vừa ngây ngô vừa sâu sắc của những đứa trẻ, cuốn sách gợi lại những trò chơi, suy nghĩ và ước mơ rất đỗi quen thuộc, đồng thời gửi gắm thông điệp nhẹ nhàng về sự trưởng thành và giá trị của ký ức. Văn phong dung dị, dí dỏm nhưng lắng đọng, khiến người lớn đọc để nhớ, trẻ em đọc để yêu.',2015,'uploads/books/1766549723_images.jpg',NULL,1,0,1,14,1,'2025-12-16 15:55:50','2025-12-24 04:15:23','Hấp dẫn, lôi cuốn'),(12,'Đất Rừng Phương Nam','dat-rung-phuong-nam','VN-008',95000.00,120000.00,40,'Đất Rừng Phương Nam là tác phẩm nổi tiếng của Đoàn Giỏi, kể về hành trình phiêu lưu của cậu bé An giữa vùng sông nước, rừng rậm Nam Bộ trong thời kỳ kháng chiến. Qua những chuyến đi đầy gian nan, tác phẩm tái hiện sinh động thiên nhiên hoang sơ, con người hào sảng và tinh thần yêu nước của miền Nam. Với giọng văn mộc mạc, giàu hình ảnh và chất sử thi, cuốn sách vừa mang giá trị văn học, vừa giúp người đọc hiểu thêm về lịch sử và văn hóa Nam Bộ.',2018,'uploads/books/1766549804_download.jpg',NULL,1,0,1,27,5,'2025-12-16 15:55:50','2025-12-24 04:16:44','Hấp dẫn, lôi cuốn'),(13,'Tắt Đèn','tat-den','VN-009',55000.00,70000.00,60,'Tắt Đèn là tiểu thuyết hiện thực phê phán tiêu biểu của Ngô Tất Tố, phản ánh sâu sắc cuộc sống cơ cực của người nông dân Việt Nam dưới ách sưu thuế nặng nề thời phong kiến – thực dân. Nhân vật chị Dậu hiện lên với hình ảnh người phụ nữ nông thôn giàu tình thương, mạnh mẽ và kiên cường khi bị dồn đến bước đường cùng. Tác phẩm có giá trị hiện thực và nhân đạo sâu sắc, là tiếng nói tố cáo xã hội bất công, đồng thời thể hiện sức sống bền bỉ của con người lao động.',2016,'uploads/books/1766549873_tat-den-9dbf3687-d792-4996-a2ab-893021d70181.webp',NULL,1,0,1,15,3,'2025-12-16 15:55:50','2025-12-24 04:17:53','Hấp dẫn, lôi cuốn'),(14,'Lão Hạc','lao-hac','VN-010',45000.00,50000.00,70,'Lão Hạc là truyện ngắn xuất sắc của Nam Cao, phản ánh chân thực và đầy xót xa số phận người nông dân nghèo trong xã hội cũ. Nhân vật lão Hạc hiện lên với tình thương con sâu nặng, lòng tự trọng cao quý nhưng bị dồn ép bởi đói nghèo và bất công. Qua giọng văn giản dị, giàu tính nhân đạo, tác phẩm không chỉ tố cáo xã hội tàn nhẫn mà còn làm nổi bật vẻ đẹp tâm hồn của con người lao động nghèo khổ.',2017,'uploads/books/1766549920_download.jpg',NULL,1,0,1,15,3,'2025-12-16 15:55:50','2025-12-24 04:18:40','Hấp dẫn, lôi cuốn'),(15,'Harry Potter và Hòn đá Phù thủy','harry-potter-1','US-001',135000.00,150000.00,100,'Cuốn sách mở đầu cho loạt truyện Harry Potter nổi tiếng toàn cầu. Câu chuyện theo chân cậu bé Harry phát hiện mình là phù thủy và bước vào thế giới phép thuật đầy kỳ bí tại trường Hogwarts. Tác phẩm kết hợp giữa trí tưởng tượng phong phú, tình bạn và cuộc chiến giữa thiện – ác.',1997,'https://images-na.ssl-images-amazon.com/images/I/81iqZ2HHD-L.jpg',NULL,1,0,1,9,2,'2025-12-16 15:55:50','2025-12-23 18:48:21','Hấp dẫn, lôi cuốn'),(16,'The Great Gatsby','the-great-gatsby','US-002',150000.00,200000.00,30,'The Great Gatsby là tiểu thuyết kinh điển của văn học Mỹ, lấy bối cảnh thập niên 1920 – thời kỳ “Jazz Age”. Tác phẩm kể về Jay Gatsby, một triệu phú bí ẩn với khát vọng theo đuổi tình yêu và giấc mơ Mỹ. Qua câu chuyện tình đầy bi kịch, cuốn sách phản ánh mặt trái của sự giàu sang, ảo tưởng về thành công và những giá trị đạo đức đang phai nhạt trong xã hội hiện đại. Văn phong tinh tế, giàu biểu tượng khiến tác phẩm trở thành chuẩn mực của văn học thế giới.',1925,'https://images-na.ssl-images-amazon.com/images/I/71FTb9X6wsL.jpg',NULL,1,0,1,8,3,'2025-12-16 15:55:50','2025-12-24 04:19:27','Hấp dẫn, lôi cuốn'),(17,'1984','1984-book','US-003',180000.00,220000.00,45,'1984 là tiểu thuyết phản địa đàng kinh điển của George Orwell, mô tả một xã hội toàn trị nơi con người bị kiểm soát tuyệt đối bởi quyền lực nhà nước, giám sát liên tục và thao túng tư tưởng. Nhân vật chính Winston Smith sống trong nỗi sợ hãi thường trực nhưng vẫn khao khát tự do, sự thật và nhân tính. Tác phẩm là lời cảnh báo mạnh mẽ về nguy cơ của chủ nghĩa độc tài, sự lạm dụng quyền lực và việc đánh mất tự do cá nhân, đồng thời vẫn giữ nguyên giá trị thời sự cho đến ngày nay.',1949,'uploads/books/1766550017_download.jpg',NULL,1,0,1,1,3,'2025-12-16 15:55:50','2025-12-24 04:20:17','Hấp dẫn, lôi cuốn'),(18,'Sapiens: A Brief History of Humankind','sapiens','US-004',250000.00,300000.00,80,'A book by Yuval Noah Harari.',2011,'https://images-na.ssl-images-amazon.com/images/I/713jIoMO3UL.jpg',NULL,1,0,3,3,3,'2025-12-16 15:55:50','2025-12-24 04:20:31','Hấp dẫn, lôi cuốn'),(19,'Rich Dad Poor Dad','rich-dad-poor-dad','US-005',120000.00,150000.00,200,'Best selling personal finance book.',1997,'https://images-na.ssl-images-amazon.com/images/I/81bsw6fnUiL.jpg',NULL,1,0,3,5,3,'2025-12-16 15:55:50','2025-12-16 15:55:50','Hấp dẫn, lôi cuốn'),(20,'To Kill a Mockingbird','to-kill-a-mockingbird','US-006',160000.00,190000.00,55,'A novel by Harper Lee.',1960,'https://images-na.ssl-images-amazon.com/images/I/81gepf1eMqL.jpg',NULL,1,0,1,1,3,'2025-12-16 15:55:50','2025-12-24 04:21:48','Hấp dẫn, lôi cuốn'),(21,'The Hobbit','the-hobbit','US-007',220000.00,280000.00,65,'Fantasy novel by J. R. R. Tolkien.',1937,'https://images-na.ssl-images-amazon.com/images/I/91b0C2YNSrL.jpg',NULL,1,0,1,11,3,'2025-12-16 15:55:50','2025-12-24 04:20:50','Hấp dẫn, lôi cuốn'),(22,'Norwegian Wood','norwegian-wood','US-008',190000.00,230000.00,40,'Norwegian Wood là tiểu thuyết nổi tiếng của Haruki Murakami, xoay quanh tuổi trẻ, tình yêu và nỗi cô đơn của con người trong xã hội hiện đại. Câu chuyện được kể qua hồi ức của Toru Watanabe về những mối quan hệ mong manh, ký ức đau buồn và sự mất mát không thể tránh khỏi. Với văn phong nhẹ nhàng, tinh tế nhưng đầy ám ảnh, tác phẩm chạm đến chiều sâu cảm xúc và trở thành một trong những cuốn sách được yêu thích nhất của Murakami trên toàn thế giới.',1987,'uploads/books/1766550096_download.jpg',NULL,1,0,1,4,3,'2025-12-16 15:55:50','2025-12-24 04:21:36','Hấp dẫn, lôi cuốn'),(23,'Think and Grow Rich','think-and-grow-rich','US-009',130000.00,160000.00,120,'Personal development and self-help book.',1937,'https://images-na.ssl-images-amazon.com/images/I/71UypkUjStL.jpg',NULL,1,0,2,5,3,'2025-12-16 15:55:50','2025-12-16 15:55:50','Hấp dẫn, lôi cuốn'),(24,'The Alchemist','the-alchemist-en','US-010',140000.00,180000.00,90,'The original English version.',1988,'https://images-na.ssl-images-amazon.com/images/I/71aFt4+OTOL.jpg',NULL,1,0,1,5,3,'2025-12-16 15:55:50','2025-12-16 15:55:50','Hấp dẫn, lôi cuốn'),(106,'Rừng Na Uy','rung-na-uy-1766515863','9780375704024',150000.00,170000.00,100,'Một tiểu thuyết giàu cảm xúc về tuổi trẻ, tình yêu và sự cô đơn. Murakami khắc họa thế giới nội tâm sâu sắc của con người hiện đại thông qua những mối quan hệ mong manh và ký ức không thể quên.',1987,'uploads/books/1766515863_images.jpg',NULL,1,0,1,8,2,'2025-12-23 18:51:03','2025-12-23 18:51:03','Hấp dẫn, lôi cuốn'),(107,'It – Gã hề ma quái','it-ga-he-ma-quai-1766516139','9781501142970',175000.00,220000.00,100,'Một trong những tiểu thuyết kinh dị nổi tiếng nhất của Stephen King. Câu chuyện xoay quanh nỗi sợ hãi thời thơ ấu và sức mạnh của tình bạn khi đối mặt với cái ác.',0,'uploads/books/1766516139_ItChapterTwoTeaser.jpg',NULL,1,0,1,10,2,'2025-12-23 18:55:39','2025-12-23 18:55:39','Hấp dẫn, lôi cuốn'),(108,'Đắc Nhân Tâm','dac-nhan-tam-1766516231','9780671027032',70000.00,98000.00,100,'Cuốn sách kinh điển về nghệ thuật giao tiếp và ứng xử trong cuộc sống. Nội dung tập trung vào cách thấu hiểu con người, xây dựng mối quan hệ bền vững và tạo ảnh hưởng tích cực.',2024,'uploads/books/1766516231_-1726817123.jpg',NULL,1,0,2,3,2,'2025-12-23 18:57:11','2025-12-23 18:57:11','Hấp dẫn, lôi cuốn'),(109,'Atomic Habits – Thói quen nguyên tử','atomic-habits-thoi-quen-nguyen-tu-1766516320','9780735211292',135000.00,145000.00,100,'Cuốn sách phân tích cách những thay đổi nhỏ trong thói quen hàng ngày có thể tạo ra kết quả lớn trong dài hạn. Nội dung khoa học, dễ hiểu và có tính ứng dụng cao.',2024,'uploads/books/1766516320_20240107_7xE6cNqlzc.jpg',NULL,1,0,2,2,2,'2025-12-23 18:58:40','2025-12-23 18:58:40','Hấp dẫn, lôi cuốn'),(115,'Tư duy nhanh và chậm','tu-duy-nhanh-va-cham-1766548578','',135000.00,165000.00,100,'Cuốn sách giải thích cách con người suy nghĩ thông qua hai hệ thống tư duy: nhanh và trực giác, chậm và lý trí. Tác phẩm giúp người đọc hiểu rõ hơn về các sai lệch trong quyết định.',2024,'uploads/books/1766548578_462558750-1083111936819329-1957541486232979466-n.webp',NULL,1,0,2,4,2,'2025-12-24 03:56:18','2025-12-24 03:56:18','Hấp dẫn, lôi cuốn'),(117,'Tư duy kinh tế hành vi','tu-duy-kinh-te-hanh-vi-1766548685','2345',140000.00,155000.00,100,'Tác phẩm phân tích hành vi kinh tế của con người dựa trên tâm lý học, giúp người đọc hiểu rõ hơn các quyết định tài chính trong đời sống và kinh doanh.',2024,'uploads/books/1766548685_tu-duy-nhu-kinh-te-gia-nhung-nha-kinh-te-vi-dai-da-dinh-hinh-the-gioi-co-the-day-chung-ta-dieu-gi-pdf.jpg',NULL,1,0,3,4,2,'2025-12-24 03:58:05','2025-12-24 03:58:05','Hấp dẫn, lôi cuốn'),(120,'Harry Potter và Phòng chứa Bí mật','harry-potter-va-phong-chua-bi-mat-1766548995','987',100000.00,145000.00,100,'Phần tiếp theo của loạt Harry Potter, tiếp tục đưa độc giả nhỏ tuổi vào thế giới phép thuật kỳ diệu với những bí ẩn hấp dẫn và bài học về tình bạn, lòng dũng cảm.',2024,'uploads/books/1766548995_download.jpg',NULL,1,0,8,9,2,'2025-12-24 04:03:15','2025-12-24 04:03:15','Hấp dẫn, lôi cuốn'),(122,'Harry Potter (English Edition)','harry-potter-english-edition-1766549231','0987',150000.00,180000.00,100,'Phiên bản tiếng Anh giúp người học ngoại ngữ nâng cao kỹ năng đọc hiểu thông qua câu chuyện quen thuộc, hấp dẫn và giàu ngữ cảnh.',2024,'uploads/books/1766549231_9781408855669.jpg',NULL,1,0,11,9,2,'2025-12-24 04:07:11','2025-12-24 04:07:11','Hấp dẫn, lôi cuốn'),(124,'Tâm lý học ứng dụng trong đời sống','tam-ly-hoc-ung-dung-trong-doi-song-1766549345','4567',0.00,170000.00,100,'Sách cung cấp kiến thức nền tảng về tâm lý học nhận thức và cách áp dụng vào học tập, công việc và đời sống hằng ngày.',2024,'uploads/books/1766549345_8936066692755.webp',NULL,1,0,12,4,2,'2025-12-24 04:09:05','2025-12-24 04:09:05','Hấp dẫn, lôi cuốn');
/*!40000 ALTER TABLE `books` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `icon` varchar(100) DEFAULT NULL,
  `status` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Văn học','van-hoc','Các tác phẩm văn học trong và ngoài nước','fa-book',1,'2025-12-16 14:51:43'),(2,'Kỹ năng sống','ky-nang-song','Sách phát triển bản thân, kỹ năng mềm','fa-bolt',1,'2025-12-16 14:51:43'),(3,'Kinh tế','kinh-te','Sách quản trị kinh doanh, tài chính','fa-chart-line',1,'2025-12-16 14:51:43'),(4,'Tâm lý học','tam-ly-hoc','Sách nghiên cứu tâm lý hành vi','fa-brain',1,'2025-12-16 14:51:43'),(5,'Tiểu thuyết','tieu-thuyet','','fa-book-open',1,'2025-12-16 15:54:47'),(6,'Trinh thám','trinh-tham','','fa-user-secret',1,'2025-12-16 15:54:47'),(7,'Kinh dị','kinh-di',NULL,'fa-ghost',1,'2025-12-16 15:54:47'),(8,'Manga - Comic','manga-comic',NULL,'fa-image',1,'2025-12-16 15:54:47'),(10,'Thiếu Nhi','thieu-nhi','','fa-folder',1,'2025-12-24 03:59:10'),(11,'Ngoại Ngữ ','ngoai-ngu','','fa-folder',1,'2025-12-24 04:04:30'),(12,'Giáo Khoa','giao-khoa','','fa-folder',1,'2025-12-24 04:07:56');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `notifications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `message` text DEFAULT NULL,
  `link` varchar(255) DEFAULT '#',
  `type` varchar(50) DEFAULT 'info',
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `order_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `book_id` int(11) DEFAULT NULL,
  `book_title` varchar(255) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `book_id` (`book_id`),
  CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_items`
--

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
INSERT INTO `order_items` VALUES (1,1,NULL,'Rich Dad Poor Dad - Tái bản lần 3',5,114947.17,574735.85),(2,2,NULL,'To Kill a Mockingbird - Tái bản lần 2',1,145431.38,145431.38),(3,3,NULL,'To Kill a Mockingbird - Tái bản lần 2',1,145431.38,145431.38),(4,4,NULL,'Tuổi Trẻ Đáng Giá Bao Nhiêu - Tái bản lần 22',1,76582.16,76582.16),(5,5,NULL,'Tuổi Trẻ Đáng Giá Bao Nhiêu - Tái bản lần 22',1,76582.16,76582.16),(6,5,NULL,'Đất Rừng Phương Nam - Tái bản lần 8',1,89704.77,89704.77),(7,5,NULL,'Sapiens: A Brief History of Humankind - Tái bản lần 26',2,237016.21,474032.42),(8,6,NULL,'To Kill a Mockingbird - Tái bản lần 2',14,145431.38,2036039.32),(9,7,5,'Mắt Biếc',1,110000.00,110000.00),(10,7,120,'Harry Potter và Phòng chứa Bí mật',1,100000.00,100000.00),(11,7,13,'Tắt Đèn',2,55000.00,110000.00),(12,7,14,'Lão Hạc',1,45000.00,45000.00),(13,7,117,'Tư duy kinh tế hành vi',1,140000.00,140000.00);
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_code` varchar(20) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `customer_name` varchar(100) DEFAULT NULL,
  `customer_phone` varchar(20) DEFAULT NULL,
  `customer_email` varchar(100) DEFAULT NULL,
  `shipping_address` text NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `shipping_fee` decimal(10,2) DEFAULT 0.00,
  `discount_amount` decimal(10,2) DEFAULT 0.00,
  `total_amount` decimal(10,2) NOT NULL,
  `payment_method` varchar(50) DEFAULT 'COD',
  `payment_status` enum('paid','unpaid') DEFAULT 'unpaid',
  `payment_proof` varchar(255) DEFAULT NULL,
  `status` enum('pending','processing','shipping','completed','cancelled') DEFAULT 'pending',
  `note` text DEFAULT NULL,
  `coupon_code` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `order_code` (`order_code`),
  KEY `user_id` (`user_id`),
  KEY `idx_orders_coupon` (`coupon_code`),
  CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES (1,'ORD-6942F1D159B7E',1,'Khách hàng 1','0900000001','khachhang1@nhasach.test','Số 1 đường Mẫu, TP. Quy Nhơn, Gia Lai',574735.85,0.00,568988.49,5747.36,'cod','unpaid',NULL,'cancelled','',NULL,'2025-12-17 18:09:21','2026-12-14 06:03:36'),(2,'ORD-6942F73683788',1,'Khách hàng 1','0900000001','khachhang1@nhasach.test','Số 1 đường Mẫu, TP. Quy Nhơn, Gia Lai',145431.38,30000.00,0.00,175431.38,'cod','unpaid',NULL,'','cháo vịt vịnh chạy vào',NULL,'2025-12-17 18:32:22','2026-12-14 06:03:36'),(3,'ORD-6944221E5FB34',NULL,'Khách vãng lai 3','0910000003','khach3@nhasach.test','Số 1 đường Mẫu, TP. Quy Nhơn, Gia Lai',145431.38,30000.00,0.00,175431.38,'cod','unpaid',NULL,'','bỏ trước cửa',NULL,'2025-12-18 15:47:42','2026-12-14 06:03:36'),(4,'ORD-69444C49CD5F0',NULL,'Khách vãng lai 4','0910000004','khach4@nhasach.test','Số 1 đường Mẫu, TP. Quy Nhơn, Gia Lai',76582.16,30000.00,0.00,106582.16,'banking','unpaid',NULL,'completed','',NULL,'2025-12-18 18:47:37','2026-12-14 06:03:36'),(5,'ORD-694453300A3F5',NULL,'Khách vãng lai 5','0910000005','khach5@nhasach.test','Số 1 đường Mẫu, TP. Quy Nhơn, Gia Lai',640319.35,0.00,0.00,640319.35,'banking','unpaid',NULL,'shipping','thánh boom hàng',NULL,'2025-12-18 19:17:04','2026-12-14 06:03:36'),(6,'ORD-694AC7ED0799E',1,'Khách hàng 1','0900000001','khachhang1@nhasach.test','Số 1 đường Mẫu, TP. Quy Nhơn, Gia Lai',2036039.32,0.00,2015678.93,20360.39,'BANK','unpaid',NULL,'completed','',NULL,'2025-12-23 16:48:45','2026-12-14 06:03:36'),(7,'ORD-694B6B4DDCDA2',1,'Khách hàng 1','0900000001','khachhang1@nhasach.test','Số 1 đường Mẫu, TP. Quy Nhơn, Gia Lai',505000.00,0.00,0.00,505000.00,'BANK','unpaid',NULL,'completed','',NULL,'2025-12-24 04:25:49','2026-12-14 06:03:36');
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `posts`
--

DROP TABLE IF EXISTS `posts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `posts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `excerpt` text DEFAULT NULL,
  `category` varchar(100) DEFAULT 'Tin tức',
  `slug` varchar(255) NOT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `content` longtext DEFAULT NULL,
  `author_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `author_name` varchar(100) DEFAULT 'Admin',
  `status` enum('published','draft','pending') DEFAULT 'draft',
  `views` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `author_id` (`author_id`),
  CONSTRAINT `posts_ibfk_1` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `posts`
--

LOCK TABLES `posts` WRITE;
/*!40000 ALTER TABLE `posts` DISABLE KEYS */;
INSERT INTO `posts` VALUES (1,'Văn hóa đọc trong kỷ nguyên số: Cơ hội hay thách thức?','Trong thời đại công nghệ 4.0, thói quen đọc sách của người trẻ đang thay đổi mạnh mẽ...','Góc Nhìn','van-hoa-doc-ky-nguyen-so','https://images.unsplash.com/photo-1481627834876-b7833e8f5570?q=80&w=1000','Nội dung bài viết...',NULL,NULL,'Nguyễn Nhật Ánh','published',1502,'2025-12-18 08:15:57'),(2,'5 Cuốn sách thay đổi tư duy tài chính của bạn năm 2025','Chưa phố những đầu sách tinh gọn giúp bạn quản lý tài chính cá nhân hiệu quả...','Review Sách','5-cuon-sach-tai-chinh','https://images.unsplash.com/photo-1554415707-6e8cfc93fe23?q=80&w=500','Nội dung...',NULL,NULL,'Bội Trân','published',3200,'2025-12-17 08:15:57'),(3,'Hội sách Mùa Thu 2025: Sự kiện văn hóa lớn nhất năm','Cùng chờ đón hàng ngàn ưu đãi và sự kiện giao lưu tác giả tại Hội sách...','Sự Kiện','hoi-sach-mua-thu','https://images.unsplash.com/photo-1507842217343-583bb726ccbe?q=80&w=500','Nội dung...',NULL,NULL,'Ban Biên Tập','published',801,'2025-12-16 08:15:57'),(4,'Số đỏ – Khi tiếng cười phơi bày sự thật cay đắng của xã hội','Số đỏ của Vũ Trọng Phụng là một trong những tác phẩm kinh điển của văn học Việt Nam, nổi bật với giọng văn trà...','Review Sách','so-do-khi-tieng-cuoi-phoi-bay-su-that-cay-dang-cua-xa-hoi-1766550659','uploads/posts/1766550659_So-do-700.jpg','<p><strong>Số đỏ</strong> của <strong>Vũ Trọng Phụng</strong> là một trong những tác phẩm kinh điển của văn học Việt Nam, nổi bật với giọng văn trào phúng sắc bén và cách phản ánh xã hội vô cùng táo bạo. Dù ra đời từ những năm 1930, nhưng giá trị và thông điệp của cuốn sách vẫn còn nguyên tính thời sự cho đến ngày nay.</p><p>Tác phẩm xoay quanh nhân vật <strong>Xuân Tóc Đỏ</strong> – một kẻ vô học, vô tình nhưng lại “phất lên” nhờ những nghịch lý của xã hội nửa thực dân nửa phong kiến. Qua từng tình huống trớ trêu, Vũ Trọng Phụng đã phơi bày bộ mặt giả dối, lố lăng của tầng lớp thượng lưu chạy theo lối sống Âu hóa nửa mùa.</p><p>Điểm đặc sắc của <i>Số đỏ</i> nằm ở tiếng cười châm biếm. Đó không chỉ là tiếng cười giải trí mà còn là tiếng cười phê phán sâu cay, buộc người đọc phải suy ngẫm về đạo đức, danh vọng và bản chất con người. Mỗi nhân vật trong truyện đều được xây dựng như một mảnh ghép sống động của xã hội đầy mâu thuẫn.</p><p>Không sử dụng những triết lý nặng nề, <i>Số đỏ</i> chinh phục người đọc bằng lối viết sinh động, đối thoại thông minh và những tình huống “cười ra nước mắt”. Chính điều này đã giúp tác phẩm vượt qua rào cản thời gian và trở thành một biểu tượng của văn học hiện thực phê phán Việt Nam.</p><p>???? <strong>Số đỏ</strong> không chỉ là một cuốn tiểu thuyết để đọc cho vui, mà còn là tấm gương phản chiếu xã hội, giúp người đọc nhìn rõ hơn những giá trị thật – giả trong cuộc sống. Đây là tác phẩm mà bất kỳ ai yêu văn học Việt Nam cũng nên đọc ít nhất một lần.</p>',NULL,1,'Ban biên tập','published',0,'2025-12-24 04:30:59');
/*!40000 ALTER TABLE `posts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `promotions`
--

DROP TABLE IF EXISTS `promotions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `promotions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `code` varchar(50) NOT NULL,
  `discount_type` enum('percent','fixed') NOT NULL,
  `discount_value` decimal(10,2) NOT NULL,
  `min_order_value` decimal(10,2) DEFAULT 0.00,
  `usage_limit` int(11) DEFAULT 0,
  `start_date` datetime DEFAULT NULL,
  `end_date` datetime DEFAULT NULL,
  `status` enum('running','expired','disabled') DEFAULT 'running',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `promotions`
--

LOCK TABLES `promotions` WRITE;
/*!40000 ALTER TABLE `promotions` DISABLE KEYS */;
INSERT INTO `promotions` VALUES (1,'Chào Hè Rực Rỡ 2024','HE2024','percent',10.00,200000.00,100,'2025-12-17 19:51:00','2025-12-24 19:51:00','running','2025-12-17 12:51:00'),(2,'Siêu Sale Sách Ngoại Văn','BOOK50K','fixed',50000.00,500000.00,50,'2025-12-17 19:51:00','2026-01-16 19:51:00','running','2025-12-17 12:51:00'),(3,'Flash Sale Cuối Tuần','FLASHWEEK','percent',20.00,0.00,200,'2025-12-12 19:51:00','2025-12-16 19:51:00','running','2025-12-17 12:51:00'),(4,'Mã Giảm Giá VIP','VIPONLY','percent',50.00,1000000.00,10,'2025-12-17 19:51:00','2026-12-17 19:51:00','disabled','2025-12-17 12:51:00'),(5,'Tri Ân Khách Hàng Mới','WELCOME','percent',5.00,0.00,1000,'2025-12-17 19:51:00','2026-03-17 19:51:00','running','2025-12-17 12:51:00'),(7,'test','TEST','percent',99.00,100000.00,5,'2025-12-17 20:18:00','2025-12-27 20:18:00','running','2025-12-17 13:18:33'),(8,'rẻ như cho ','REQUA','fixed',900000.00,50000.00,5,'2025-12-18 00:42:00','2026-01-04 00:42:00','running','2025-12-17 17:42:51');
/*!40000 ALTER TABLE `promotions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `publishers`
--

DROP TABLE IF EXISTS `publishers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `publishers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `publishers`
--

LOCK TABLES `publishers` WRITE;
/*!40000 ALTER TABLE `publishers` DISABLE KEYS */;
INSERT INTO `publishers` VALUES (1,'NXB Hội Nhà Văn','65 Nguyễn Du, Hà Nội','02438222135',NULL),(2,'NXB Thế Giới','46 Trần Hưng Đạo, Hà Nội','02438253841',NULL),(3,'NXB Tổng Hợp TP.HCM','62 Nguyễn Thị Minh Khai, Q1','02838225340',NULL),(4,'NXB Trẻ','TP.HCM',NULL,NULL),(5,'NXB Kim Đồng','Hà Nội',NULL,NULL),(6,'Nhã Nam','Hà Nội',NULL,NULL),(7,'NXB Lao Động','Hà Nội',NULL,NULL);
/*!40000 ALTER TABLE `publishers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reviews`
--

DROP TABLE IF EXISTS `reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `reviews` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `rating` tinyint(1) DEFAULT 5,
  `comment` text DEFAULT NULL,
  `status` enum('pending','approved','hidden') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `book_id` (`book_id`),
  CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reviews`
--

LOCK TABLES `reviews` WRITE;
/*!40000 ALTER TABLE `reviews` DISABLE KEYS */;
INSERT INTO `reviews` VALUES (1,1,5,5,'Sách rất hay, bìa đẹp, giao hàng nhanh!','approved','2025-12-23 16:28:54'),(2,1,7,4,'Nội dung ổn nhưng giấy hơi mỏng.','approved','2025-12-23 16:28:54'),(3,2,5,5,'Tuyệt phẩm! Đọc đi đọc lại vẫn thấy xúc động.','pending','2025-12-23 16:28:54');
/*!40000 ALTER TABLE `reviews` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `subscribers`
--

DROP TABLE IF EXISTS `subscribers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `subscribers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `status` enum('active','unsubscribed') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `subscribers`
--

LOCK TABLES `subscribers` WRITE;
/*!40000 ALTER TABLE `subscribers` DISABLE KEYS */;
INSERT INTO `subscribers` VALUES (1,'dangky1@nhasach.test','active','2025-12-23 16:29:07'),(2,'dangky2@nhasach.test','active','2025-12-23 16:29:07'),(3,'dangky3@nhasach.test','unsubscribed','2025-12-23 16:29:07'),(4,'dangky4@nhasach.test','active','2025-12-23 16:41:43');
/*!40000 ALTER TABLE `subscribers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `support_messages`
--

DROP TABLE IF EXISTS `support_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `support_messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `session_id` varchar(100) DEFAULT NULL,
  `message` text NOT NULL,
  `reply` text DEFAULT NULL,
  `status` enum('pending','replied') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `support_messages`
--

LOCK TABLES `support_messages` WRITE;
/*!40000 ALTER TABLE `support_messages` DISABLE KEYS */;
/*!40000 ALTER TABLE `support_messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_addresses`
--

DROP TABLE IF EXISTS `user_addresses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_addresses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `type` varchar(50) DEFAULT 'Nhà riêng',
  `contact_name` varchar(100) DEFAULT NULL,
  `contact_phone` varchar(20) DEFAULT NULL,
  `address_detail` text NOT NULL,
  `is_default` tinyint(1) DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `user_addresses_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_addresses`
--

LOCK TABLES `user_addresses` WRITE;
/*!40000 ALTER TABLE `user_addresses` DISABLE KEYS */;
INSERT INTO `user_addresses` VALUES (1,1,'Nhà riêng','Khách hàng 1','0900000001','Số 1 đường Mẫu, TP. Quy Nhơn, Gia Lai',1);
/*!40000 ALTER TABLE `user_addresses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `gender` enum('male','female','other') DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `role` enum('admin','customer') DEFAULT 'customer',
  `status` enum('active','inactive','banned') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Khách hàng 1','khachhang1@nhasach.test','$2y$10$N8vw5l9RXpbFFf4PEByJSuXWeJ1D84soTCYTyQw7iFo.iYr6JF/0y','0900000001','male',NULL,'customer','active','2025-12-17 06:48:36','2026-12-14 06:03:36'),(2,'Quản trị viên 2','admin2@nhasach.test','$2y$10$N8vw5l9RXpbFFf4PEByJSuXWeJ1D84soTCYTyQw7iFo.iYr6JF/0y','0900000002',NULL,NULL,'admin','active','2025-12-18 09:16:44','2026-12-14 06:03:36'),(3,'Khách hàng 3','khachhang3@nhasach.test','$2y$10$N8vw5l9RXpbFFf4PEByJSuXWeJ1D84soTCYTyQw7iFo.iYr6JF/0y','0900000003','male',NULL,'customer','banned','2025-12-19 11:30:33','2026-12-14 06:03:36');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed
