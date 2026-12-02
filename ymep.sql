-- =====================================================================
-- YMEP website database (MySQL / MariaDB)  -  complete, ready to migrate
-- Import:  phpMyAdmin > create database "ymep_db" (utf8mb4) > Import this file
-- Safe to import twice: tables use IF NOT EXISTS and sample rows use INSERT IGNORE.
-- No admin account is included. Create yours at /admin/setup.php, then delete that file.
-- =====================================================================
/*M!999999\- enable the sandbox mode */ 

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
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE IF NOT EXISTS `admins` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_login` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE IF NOT EXISTS `login_attempts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `ip` varchar(45) NOT NULL,
  `attempted_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `ip` (`ip`,`attempted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE IF NOT EXISTS `media` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `filename` varchar(120) NOT NULL,
  `original_name` varchar(200) NOT NULL DEFAULT '',
  `alt_text` varchar(200) NOT NULL DEFAULT '',
  `caption` varchar(255) NOT NULL DEFAULT '',
  `in_gallery` tinyint(1) NOT NULL DEFAULT 0,
  `width` int(11) NOT NULL DEFAULT 0,
  `height` int(11) NOT NULL DEFAULT 0,
  `size_kb` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `filename` (`filename`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE IF NOT EXISTS `members` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `full_name` varchar(120) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `district` varchar(80) DEFAULT NULL,
  `member_type` enum('Member','Volunteer','Mentor') NOT NULL DEFAULT 'Member',
  `programme_id` int(11) NOT NULL,
  `message` text DEFAULT NULL,
  `status` enum('Pending','Approved','Rejected') NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `fk_member_programme` (`programme_id`),
  CONSTRAINT `fk_member_programme` FOREIGN KEY (`programme_id`) REFERENCES `programmes` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE IF NOT EXISTS `messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `email` varchar(150) NOT NULL,
  `subject` varchar(150) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE IF NOT EXISTS `partners` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `website` varchar(255) DEFAULT NULL,
  `logo` varchar(120) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_visible` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE IF NOT EXISTS `posts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(200) NOT NULL,
  `slug` varchar(120) NOT NULL,
  `excerpt` varchar(300) NOT NULL,
  `body` mediumtext NOT NULL,
  `published_at` date NOT NULL,
  `image` varchar(120) DEFAULT NULL,
  `category` varchar(20) NOT NULL DEFAULT 'News',
  `status` varchar(12) NOT NULL DEFAULT 'Published',
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE IF NOT EXISTS `programmes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(150) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `summary` varchar(255) NOT NULL,
  `icon` varchar(4) NOT NULL DEFAULT '*',
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `image` varchar(120) DEFAULT NULL,
  `details` mediumtext DEFAULT NULL,
  `is_visible` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE IF NOT EXISTS `site_content` (
  `ckey` varchar(60) NOT NULL,
  `cvalue` mediumtext DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`ckey`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE IF NOT EXISTS `team` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `role` varchar(120) NOT NULL,
  `bio` text DEFAULT NULL,
  `photo` varchar(120) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_visible` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

/*M!999999\- enable the sandbox mode */ 

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

/*!40000 ALTER TABLE `programmes` DISABLE KEYS */;
INSERT IGNORE INTO `programmes` VALUES
(1,'Education, Learning and Skills Development','education-skills','Relevant knowledge and practical, market-ready skills that complement formal education.','E',1,NULL,'<p>This programme will promote continuous learning and the development of practical competencies relevant to young people\'s personal, academic, professional, and entrepreneurial journeys.</p><p>The programme may provide:</p><ul><li>Practical skills training</li><li>Digital literacy</li><li>Communication and interpersonal skills</li><li>Critical thinking and problem-solving</li><li>Financial literacy</li><li>Career preparation</li><li>Life skills</li><li>Research and information skills</li><li>Workshops and seminars</li><li>Peer-learning opportunities</li></ul><p>YMEP will seek to complement existing educational systems by creating opportunities for young people to apply knowledge in practical situations.</p><p>The programme will also encourage a culture of lifelong learning, recognising that young people must continue developing their abilities as technology, industries, and social conditions change.</p><h3>Intended contribution</h3><p>To help young people develop relevant capabilities that can strengthen their confidence, adaptability, productivity, and ability to pursue different pathways.</p>',1),
(2,'Entrepreneurship and Livelihood Development','entrepreneurship','Business planning, financial literacy and support to turn ideas into sustainable ventures.','$',2,NULL,'<p>YMEP will promote entrepreneurship as an avenue through which young people can create value, pursue livelihoods, and develop solutions to community needs.</p><p>The programme will expose participants to areas such as:</p><ul><li>Identifying opportunities</li><li>Business idea development</li><li>Business planning</li><li>Financial management</li><li>Marketing</li><li>Customer understanding</li><li>Digital entrepreneurship</li><li>Innovation</li><li>Enterprise management</li><li>Responsible business practices</li><li>Networking and business exposure</li></ul><p>Rather than presenting entrepreneurship as an easy or guaranteed route to success, YMEP will emphasise the importance of planning, discipline, learning, market understanding, resilience, and responsible decision-making.</p><p>Where appropriate, young entrepreneurs may be connected with mentors, technical experts, business networks, and potential partners.</p>',1),
(3,'Career Guidance and Professional Development','career-guidance','Guidance on career choices, employability and preparing for the world of work.','C',3,NULL,'<p>Many young people make career decisions without sufficient exposure to the range of opportunities available to them.</p><p>YMEP will create platforms through which young people can gain broader understanding of different professions, industries, career pathways, workplace expectations, and emerging opportunities.</p><p>Possible activities may include:</p><ul><li>Career guidance sessions</li><li>Professional talks</li><li>Career exploration forums</li><li>CV and application preparation</li><li>Interview preparation</li><li>Workplace-readiness sessions</li><li>Industry exposure</li><li>Professional networking</li><li>Internship and volunteering information</li><li>Career mentorship</li></ul><p>The programme will encourage young people to make career decisions based on self-awareness, informed exploration, skills, interests, values, and realistic understanding of opportunities.</p>',1),
(4,'Mentorship and Role Model Programme','mentorship','Connecting young people with professionals, entrepreneurs and positive role models.','M',4,NULL,'<p>YMEP will develop opportunities for young people to interact with individuals who can provide experience-based guidance and encouragement.</p><p>Mentors may come from fields such as:</p><ul><li>Business</li><li>Education</li><li>Technology</li><li>Science</li><li>Public service</li><li>Creative industries</li><li>Professional practice</li><li>Community development</li><li>Entrepreneurship</li><li>Leadership</li></ul><p>The programme will emphasise responsible and appropriate mentorship relationships built around respect, trust, boundaries, learning, and accountability.</p><p>Possible activities may include one-on-one mentorship, group mentorship, professional talks, mentoring circles, career conversations, and experience-sharing sessions.</p>',1),
(5,'Innovation, Technology and Digital Development','innovation-digital','Digital literacy, responsible technology use and creative, tech-enabled solutions.','D',5,NULL,'<p>Technology is transforming the way people learn, communicate, work, create businesses, and solve problems.</p><p>YMEP will therefore encourage young people to develop the ability to use technology creatively, responsibly, and productively.</p><p>The programme may support:</p><ul><li>Digital skills training</li><li>Technology awareness</li><li>Digital entrepreneurship</li><li>Innovation challenges</li><li>Idea development</li><li>Problem-solving competitions</li><li>Technology-based community solutions</li><li>Digital communication</li><li>Responsible technology use</li><li>Exposure to emerging technologies</li></ul><p>Young people will be encouraged to move beyond being consumers of technology and explore how technology can be used to create, solve problems, communicate, learn, and generate value.</p>',1),
(6,'Youth Leadership and Personal Development','leadership','Building ethical, accountable leaders with confidence, character and purpose.','L',6,NULL,'<p>YMEP will support the development of young people who are capable of taking responsibility and positively influencing others.</p><p>The programme will explore areas such as:</p><ul><li>Self-awareness</li><li>Confidence and communication</li><li>Teamwork</li><li>Decision-making</li><li>Ethical leadership</li><li>Conflict management</li><li>Public speaking</li><li>Time management</li><li>Responsibility</li><li>Emotional intelligence</li><li>Service-oriented leadership</li></ul><p>Special attention will be given to developing leadership that is based on character, accountability, service, humility, discipline, and responsible use of influence.</p><p>The programme will seek to prepare young people for leadership within their families, institutions, workplaces, communities, organisations, and other areas of society.</p>',1),
(7,'Youth Networking and Positive Exchange','networking','Forums and platforms to share ideas, experiences and build useful relationships.','N',7,NULL,'<p>YMEP believes that opportunities often emerge through meaningful connections.</p><p>This programme will create spaces where young people can interact with peers, professionals, entrepreneurs, organisations, mentors, institutions, and other stakeholders.</p><p>Possible activities may include:</p><ul><li>Youth conferences</li><li>Networking events</li><li>Round-table discussions</li><li>Youth forums</li><li>Professional mixers</li><li>Knowledge-sharing sessions</li><li>Exchange programmes</li><li>Collaborative projects</li><li>Youth dialogues</li></ul><p>The purpose will be to create an environment where young people can share ideas, learn from different experiences, discover opportunities, and develop constructive relationships.</p>',1),
(8,'Community Service and Social Impact','community-service','Volunteerism and youth-led projects that address real local challenges.','S',8,NULL,'<p>YMEP will encourage young people to use their abilities in ways that contribute to their communities.</p><p>The programme may support youth participation in:</p><ul><li>Community service</li><li>Volunteer activities</li><li>Environmental initiatives</li><li>Educational outreach</li><li>Community awareness activities</li><li>Youth-led development projects</li><li>Social innovation</li><li>Community problem-solving</li><li>Public-interest initiatives</li></ul><p>Young people will be encouraged to identify appropriate community needs and participate in developing responsible solutions.</p><p>This programme reflects YMEP\'s belief that personal development becomes more meaningful when it is accompanied by a willingness to serve and contribute.</p>',1),
(9,'Research, Advocacy and Knowledge Generation','research-advocacy','Evidence, advocacy and knowledge sharing to strengthen youth development work.','R',9,NULL,'<p>YMEP will seek to understand the experiences, aspirations, opportunities, and challenges affecting young people.</p><p>Research and knowledge-generation activities may include:</p><ul><li>Youth surveys</li><li>Community consultations</li><li>Needs assessments</li><li>Youth forums</li><li>Research publications</li><li>Policy discussions</li><li>Knowledge-sharing events</li><li>Documentation of youth experiences</li><li>Programme learning</li></ul><p>Where appropriate, evidence generated through such activities can inform YMEP\'s programmes and contribute to wider discussions concerning youth development.</p><p>The organisation will seek to ensure that young people\'s experiences and perspectives are heard, documented, and considered.</p>',1),
(10,'Youth Opportunity and Connection Hub','opportunity-hub','A hub linking young people to scholarships, internships, training and funding.','O',10,NULL,'<p>As YMEP develops, it may establish a structured platform for connecting young people with relevant opportunities.</p><p>These could include information about:</p><ul><li>Training programmes</li><li>Scholarships</li><li>Internships</li><li>Volunteering</li><li>Competitions</li><li>Entrepreneurship opportunities</li><li>Professional events</li><li>Mentorship opportunities</li><li>Innovation programmes</li><li>Relevant partnerships</li></ul><p>The purpose will be to reduce the gap between young people seeking opportunities and organisations or institutions providing legitimate opportunities.</p><p>Information will be shared responsibly, with appropriate consideration for accuracy and participant safety.</p>',1);
/*!40000 ALTER TABLE `programmes` ENABLE KEYS */;

/*!40000 ALTER TABLE `posts` DISABLE KEYS */;
INSERT IGNORE INTO `posts` VALUES
(1,'Youth Empowerment in Uganda: Why Skills, Mentorship and Opportunity Matter','youth-empowerment-in-uganda','Why youth empowerment in Uganda depends on practical skills, mentorship, entrepreneurship and access to real opportunities.','<p>Youth empowerment in Uganda is not a slogan; it is one of the most practical investments the country can make. Uganda has one of the youngest populations in the world, and that energy, creativity and ambition can drive national development. But potential alone is not enough. Young people also need skills, guidance, networks and real opportunities to turn their talents into results.</p><p>The scale of the challenge is clear. According to the Uganda Bureau of Statistics, the unemployment rate among young people aged 15 to 24 was 17.9%, while 42.6% of people in this age group were not in employment, education or training. Behind these numbers are real young people: a graduate with no workplace experience, a talented creative with no platform, or an aspiring entrepreneur with an idea but no mentor.</p><p>At Young Minds Elevation Platform (YMEP), we believe the problem is not simply a shortage of jobs. It is a shortage of pathways. A young person may have an academic qualification but lack practical skills. Another may have a promising business idea but lack financial literacy or marketing knowledge. Another may have talent but no connections. Closing these gaps requires education, skills, mentorship, innovation, entrepreneurship and networks to work together.</p><p>Skills come first. The modern economy rewards digital literacy, communication, critical thinking, teamwork, leadership, financial literacy and adaptability. Formal education remains essential, but it works best when it is combined with practical experience. This is why our programmes focus on learning by doing, so that young people can apply what they learn to real-life challenges in their communities.</p><p>Mentorship is the second pillar. Young people make big decisions about education, careers and business early in life, often with limited experience. A trusted mentor can help them understand their strengths, avoid preventable mistakes and build confidence. By connecting young people with professionals, entrepreneurs, educators and community leaders, we help them learn from those who have walked the road before.</p><p>Entrepreneurship and innovation form the third pillar. Not every young person will find formal employment, and the economy also needs young people who can create value and employ others. Real entrepreneurship, however, is more than starting a business. It needs discipline, planning, resilience and the ability to solve problems that customers actually care about. Through training, practical exposure and networking, YMEP helps young people turn ideas into sustainable ventures.</p><p>The fourth pillar is opportunity itself. Many opportunities, such as scholarships, internships, training programmes, competitions and funding, go unused because young people never hear about them. Positive exchange and networking platforms make information and relationships available to every young person, not only those who already have connections. Inclusion matters here: talent should never be overlooked simply because someone lacks money or contacts.</p><p>Finally, empowerment must include character and service. We encourage young people to grow into responsible, ethical and accountable leaders who give back through volunteering and community projects. When young people help solve local problems, they gain experience, build confidence and strengthen the communities around them.</p><p>The journey we promote is simple: potential, knowledge, skills, mentorship, opportunity, action and impact. Every young mind carries potential, and our responsibility is to help turn that potential into purpose. If you are a young person looking for direction, a professional willing to mentor, or an organisation that wants to invest in the next generation, we invite you to join Young Minds Elevation Platform. Together, we can build pathways for many, because we aspire to inspire before we expire.</p>','2026-11-06',NULL,'News','Published');
/*!40000 ALTER TABLE `posts` ENABLE KEYS */;

/*!40000 ALTER TABLE `site_content` DISABLE KEYS */;
INSERT IGNORE INTO `site_content` VALUES
('schema_version','3','2026-11-07 20:29:37');
/*!40000 ALTER TABLE `site_content` ENABLE KEYS */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

