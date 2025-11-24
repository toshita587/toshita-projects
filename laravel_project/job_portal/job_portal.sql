-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 07, 2025 at 01:56 PM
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
-- Database: `job_portal`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Business and Management:', 1, '2025-03-19 11:50:31', '2025-03-19 11:50:31'),
(2, 'Creative Arts', 1, '2025-03-19 11:50:31', '2025-03-19 11:50:31'),
(3, 'Human Resources', 1, '2025-03-19 11:50:31', '2025-03-19 11:50:31'),
(4, 'Information Tecnology', 1, '2025-03-19 11:50:31', '2025-03-19 11:50:31'),
(5, 'Healthcare', 1, '2025-03-19 11:50:31', '2025-03-19 11:50:31'),
(6, 'Education', 1, '2025-04-30 12:08:34', '2025-04-30 14:03:34'),
(7, 'Finance', 1, '2025-04-30 14:05:26', '2025-04-30 14:05:26'),
(8, 'Software Developer', 1, '2025-04-30 14:05:53', '2025-04-30 14:05:53');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `job_type_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `vacancy` int(11) NOT NULL,
  `salary` varchar(255) DEFAULT NULL,
  `location` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `benefits` text DEFAULT NULL,
  `responsibility` text DEFAULT NULL,
  `qualifications` text DEFAULT NULL,
  `keywords` text DEFAULT NULL,
  `experience` varchar(255) NOT NULL,
  `company_name` varchar(255) NOT NULL,
  `company_location` varchar(255) DEFAULT NULL,
  `company_website` varchar(255) DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `isFeatured` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `jobs`
--

INSERT INTO `jobs` (`id`, `title`, `category_id`, `job_type_id`, `user_id`, `vacancy`, `salary`, `location`, `description`, `benefits`, `responsibility`, `qualifications`, `keywords`, `experience`, `company_name`, `company_location`, `company_website`, `status`, `isFeatured`, `created_at`, `updated_at`) VALUES
(24, 'content writer', 2, 1, 3, 5, '20k', 'jaisalmer', 'education website', 'perimium salary', 'daily work', 'crtified', 'content', '3', 'abv acomany', 'jaisalmer', 'www.hvbrjh.com', 1, 0, '2025-04-13 09:26:04', '2025-04-13 09:26:04'),
(25, 'PHP Developer', 4, 2, 14, 10, '20k', 'jaisalmer', 'We are looking for a talented and motivated PHP Developer to join our team. As a PHP Developer, you will be responsible for developing, maintaining, and improving web-based applications, ensuring high performance and responsiveness to requests from the front-end.\r\n\r\nYou should be a team player with a keen eye for detail and problem-solving skills. Your primary focus will be the development of all server-side logic, definition, and maintenance of the central database, and ensuring high performance and responsiveness to requests from the front-end.', 'Competitive salary based on experience.\r\n\r\nFlexible working hours and remote work options.\r\n\r\nHealth, dental, and vision insurance (if applicable).\r\n\r\nPaid time off and holidays.\r\n\r\nProfessional development opportunities.\r\n\r\nAccess to online courses and certifications.\r\n\r\nCollaborative and supportive work environment.\r\n\r\nTeam events, workshops, and tech meetups.', 'Develop, test, and maintain high-quality web applications using PHP.\r\n\r\nCollaborate with cross-functional teams to define, design, and ship new features.\r\n\r\nBuild efficient, testable, and reusable PHP modules.\r\n\r\nTroubleshoot, debug, and optimize existing systems.\r\n\r\nIntegrate data from various back-end services and databases.\r\n\r\nFollow best practices for web development, security, and performance.', 'Bachelor\'s degree in Computer Science, Information Technology, or a related field (or equivalent experience).\r\n\r\nProven experience as a PHP Developer (minimum [X] years).\r\n\r\nStrong knowledge of PHP frameworks (Laravel, Symfony, CodeIgniter, etc.).\r\n\r\nProficiency in front-end technologies: HTML5, CSS3, JavaScript, jQuery.\r\n\r\nExperience with MySQL or similar relational databases.\r\n\r\nFamiliarity with version control tools (e.g., Git).\r\n\r\nUnderstanding of MVC architecture and RESTful API integration.\r\n\r\nGood problem-solving skills and attention to detail.\r\n\r\nExcellent communication and teamwork skills.', 'php,developer,it', '2', 'vardhaman technologies', 'jaisalmer', 'www.vardhamantechnologies.com', 1, 0, '2025-04-30 08:27:26', '2025-04-30 08:27:26'),
(26, 'Java Developer', 8, 2, 14, 4, '45k', 'Noida', 'We are seeking a highly skilled and detail-oriented Java Developer to join our software development team. In this role, you will be responsible for designing, developing, and maintaining high-performance, scalable Java applications. You’ll work closely with cross-functional teams to deliver reliable and efficient software solutions that meet client and business needs.\r\n\r\nThe ideal candidate is passionate about Java technologies, has a strong understanding of software engineering principles, and enjoys solving complex problems.', 'Competitive salary based on experience.\r\n\r\nFlexible working hours and remote work options.\r\n\r\nHealth, dental, and vision insurance (as applicable).\r\n\r\nPaid vacation, sick leave, and holidays.\r\n\r\nCareer growth and advancement opportunities.\r\n\r\nLearning and development budget (courses, certifications).\r\n\r\nFriendly, collaborative team culture.\r\n\r\nRetirement/pension plan (if applicable).\r\n\r\nTeam-building events and tech workshops.', 'Design, implement, and maintain Java-based applications.\r\n\r\nParticipate in the full software development lifecycle — from requirements gathering to deployment.\r\n\r\nWrite clean, scalable, and efficient code.\r\n\r\nDebug and resolve software defects and issues.\r\n\r\nCollaborate with front-end developers, product managers, and other stakeholders.\r\n\r\nEnsure designs comply with specifications and standards.\r\n\r\nPerform code reviews and contribute to best practices.\r\n\r\nOptimize application performance for maximum speed and scalability.\r\n\r\nStay up to date with the latest Java technologies and industry trends.', 'Bachelor\'s degree in Computer Science, Software Engineering, or a related field (or equivalent experience).\r\n\r\nProven experience as a Java Developer or Software Engineer.\r\n\r\nProficiency in Java, J2EE, and related frameworks (e.g., Spring, Hibernate).\r\n\r\nExperience with databases like MySQL, PostgreSQL, or Oracle.\r\n\r\nFamiliarity with build tools such as Maven or Gradle.\r\n\r\nSolid understanding of object-oriented programming and design patterns.\r\n\r\nKnowledge of RESTful APIs and web services.\r\n\r\nExperience with version control systems (e.g., Git).\r\n\r\nStrong problem-solving and analytical skills.\r\n\r\nExcellent communication and teamwork abilities.', 'java,developer,software', '5', 'ttech', 'Noida', 'www.ttech.com', 1, 0, '2025-04-30 08:44:02', '2025-04-30 08:44:02'),
(27, 'Full Stack Developer (Java + Front-End)', 8, 5, 14, 1, '20k', 'Ahemdabad', 'We are looking for a talented and versatile Full Stack Developer to join our growing tech team. In this role, you will be responsible for building end-to-end web applications, from designing robust back-end services in Java to crafting responsive and intuitive front-end interfaces.\r\n\r\nYou’ll work closely with designers, engineers, and product managers to deliver high-quality software solutions that delight users and scale with business needs. If you enjoy solving challenges across the full web stack and love staying on the edge of modern development practices, we’d love to hear from you.', 'Competitive salary with performance-based bonuses.\r\n\r\nFlexible working hours and remote work options.\r\n\r\nComprehensive health, dental, and vision insurance.\r\n\r\nPaid vacation, holidays, and sick leave.\r\n\r\nCareer development support (certifications, courses, events).\r\n\r\nCollaborative and inclusive work environment.\r\n\r\nAccess to the latest tools, tech, and hardware.\r\n\r\nRegular team activities, hackathons, and innovation days.', 'Design, develop, and maintain scalable web applications using Java and modern front-end frameworks.\r\n\r\nBuild responsive UIs using HTML, CSS, and JavaScript (React, Angular, or Vue).\r\n\r\nCreate and consume RESTful APIs and work with relational databases.\r\n\r\nWrite clean, maintainable, and efficient code following best practices.\r\n\r\nCollaborate with cross-functional teams on planning, implementation, and deployment.\r\n\r\nOptimize applications for performance, scalability, and security.\r\n\r\nParticipate in code reviews, testing, and continuous improvement.\r\n\r\nStay current with emerging technologies and trends in full stack development.', 'Bachelor\'s degree in Computer Science, Engineering, or a related field.\r\n\r\nProven experience in full stack development (Java back end + modern front end).\r\n\r\nProficiency in Java and frameworks like Spring Boot or Hibernate.\r\n\r\nExperience with front-end libraries/frameworks (React, Angular, or Vue).\r\n\r\nStrong understanding of HTML5, CSS3, JavaScript, and responsive design.\r\n\r\nFamiliarity with databases like MySQL, PostgreSQL, or MongoDB.\r\n\r\nExperience with Git and version control workflows.\r\n\r\nSolid understanding of RESTful APIs, JSON, and web architecture.\r\n\r\nGood problem-solving and debugging skills.\r\n\r\nStrong communication and team collaboration abilities.', 'freelance,software,developer', '2', 'zirodha', 'Ahemdabad', 'zirodha.com', 1, 0, '2025-04-30 08:47:25', '2025-04-30 08:47:25'),
(28, 'Project Manager', 1, 2, 14, 3, '50k', 'jaipur', 'We are looking for a highly organized and results-driven Project Manager to lead, plan, and execute projects from initiation to completion. As a Project Manager, you will work closely with cross-functional teams to deliver projects on time, within scope, and on budget while meeting high-quality standards. Your leadership and communication skills will be essential in aligning project objectives with business goals and ensuring stakeholder satisfaction.\r\n\r\nThe ideal candidate is a strategic thinker with excellent time management, problem-solving abilities, and a passion for delivering high-impact results.', 'Competitive salary and project performance bonuses.\r\n\r\nHealth, dental, and vision insurance.\r\n\r\nFlexible working hours and remote/hybrid work options.\r\n\r\nPaid vacation, sick leave, and holidays.\r\n\r\nProfessional development support (courses, certifications, conferences).\r\n\r\nRetirement savings plan or 401(k).\r\n\r\nCreative and collaborative team culture.\r\n\r\nWellness programs and team-building activities.', 'Project Planning: Define project scope, goals, deliverables, timelines, and resource requirements in collaboration with stakeholders and team leads.\r\n\r\nTask Management: Break down complex projects into actionable tasks, assign responsibilities, and manage workload distribution using project management tools.\r\n\r\nBudget & Timeline Management: Monitor project budgets, timelines, and resources to ensure efficient project execution and delivery.\r\n\r\nTeam Coordination: Collaborate with designers, developers, marketers, and other stakeholders to ensure smooth workflow and timely task completion.\r\n\r\nRisk Management: Proactively identify, assess, and mitigate project risks and obstacles.\r\n\r\nProgress Tracking: Track project performance using KPIs, milestone reports, and daily/weekly check-ins to ensure alignment with goals.\r\n\r\nStakeholder Communication: Act as the primary point of contact between internal teams and clients or upper management. Provide regular updates and reports.\r\n\r\nProcess Improvement: Continuously evaluate project management processes and suggest enhancements for greater efficiency and productivity.\r\n\r\nDocumentation: Maintain comprehensive project documentation including plans, reports, meeting notes, and post-project evaluations.\r\n\r\nQuality Assurance: Ensure deliverables meet business and quality standards before final delivery or release.', 'Bachelor’s degree in Project Management, Business, Computer Science, or a related field.\r\n\r\nProven experience as a Project Manager, Product Manager, or in a similar leadership role.\r\n\r\nStrong understanding of project management methodologies (Agile, Scrum, Waterfall, etc.).\r\n\r\nProficiency with project management tools like Asana, Jira, Trello, Monday.com, or Microsoft Project.\r\n\r\nExcellent leadership, communication, and interpersonal skills.\r\n\r\nAbility to manage multiple priorities in a fast-paced environment.\r\n\r\nStrong problem-solving and decision-making capabilities.\r\n\r\nAbility to manage cross-functional teams and external vendors or partners.\r\n\r\nFamiliarity with time-tracking, budgeting, and project KPIs.\r\n\r\nComfortable working with remote and distributed teams.', 'manager,managment', '10', 'Sugar comestics', 'jaipur', 'sugar.com', 1, 0, '2025-04-30 08:51:12', '2025-04-30 08:51:12'),
(29, 'Editor', 2, 3, 14, 1, '12k', 'hydrabad', 'We are looking for a meticulous and creative Editor to join our content or publishing team. As an Editor, your primary responsibility will be to ensure that all written content is accurate, engaging, on-brand, and ready for publication. You will work closely with writers, content strategists, and designers to shape content that meets high editorial standards and resonates with the intended audience.\r\n\r\nThe ideal candidate has a sharp eye for detail, excellent grammar and language skills, and the ability to manage multiple editing projects with precision and efficiency. Whether it’s blogs, articles, scripts, or marketing copy, your role is critical in maintaining content quality and consistency.', 'Competitive salary with performance bonuses.\r\n\r\nRemote work flexibility and hybrid work options.\r\n\r\nPaid vacation, holidays, and sick leave.\r\n\r\nHealth, dental, and vision insurance.\r\n\r\nOpportunities for professional development and training.\r\n\r\nAccess to editing tools, style guides, and resources.\r\n\r\nCollaborative, supportive work environment with a content-first mindset.\r\n\r\nOpportunity to work with a talented team of writers, marketers, and creatives.', 'Content Review: Edit, proofread, and polish content for grammar, clarity, consistency, tone, and accuracy before publication.\r\n\r\nStyle & Tone Management: Ensure all content aligns with brand voice, tone, and editorial style guides.\r\n\r\nFact-Checking: Verify facts, data, and sources to ensure content accuracy and credibility.\r\n\r\nCollaborate with Writers: Provide constructive feedback to writers and work closely with them to improve content quality.\r\n\r\nContent Planning Support: Assist in editorial planning, topic brainstorming, and content calendar management.\r\n\r\nContent Structuring: Reorganize and rewrite content for better flow, readability, and audience engagement.\r\n\r\nCross-Channel Editing: Review content for various formats such as blog posts, newsletters, website copy, social media captions, and printed materials.\r\n\r\nSEO Optimization: Ensure content is optimized for search engines while maintaining readability and engagement.\r\n\r\nQuality Control: Maintain consistency in terminology, formatting, and style across all content.\r\n\r\nDeadlines & Workflow: Manage multiple editing projects simultaneously and meet strict deadlines.', 'Bachelor’s degree in English, Journalism, Communications, or a related field.\r\n\r\nProven work experience as an Editor, Copy Editor, Content Editor, or similar role.\r\n\r\nExceptional command of the English language and grammar.\r\n\r\nStrong attention to detail with excellent proofreading skills.\r\n\r\nExperience working with style guides (e.g., AP Stylebook, Chicago Manual of Style).\r\n\r\nProficient in editing tools such as Google Docs, Microsoft Word, and editorial management tools like Grammarly, Hemingway, or Contentful.\r\n\r\nFamiliarity with content management systems (CMS) such as WordPress.\r\n\r\nAbility to give constructive feedback and work collaboratively with writers and other team members.\r\n\r\nUnderstanding of SEO principles and how to apply them in content editing.', 'editing,editor,creative', '3', 'lenscart', 'hydrabad', 'lenscart.com', 1, 0, '2025-04-30 08:55:23', '2025-04-30 08:55:23'),
(30, 'Game Designer', 4, 1, 14, 30, '12k', 'odisa', 'We are seeking a passionate and creative Game Designer to join our team in creating immersive and exciting gaming experiences. As a Game Designer, you will be responsible for developing gameplay mechanics, systems, levels, and other game elements that contribute to the overall player experience. You will work closely with artists, programmers, and other team members to bring game concepts to life and ensure that the game is fun, balanced, and engaging.\r\n\r\nThe ideal candidate should have a deep understanding of game mechanics, storytelling, and player psychology, along with the technical ability to communicate effectively with other team members. This is an exciting opportunity to contribute to the development of high-quality games that captivate players.', 'Competitive salary and performance-based incentives.\r\n\r\nFlexible working hours and remote work options.\r\n\r\nHealth, dental, and vision insurance.\r\n\r\nPaid time off, sick leave, and public holidays.\r\n\r\nProfessional development opportunities (courses, certifications, conferences).\r\n\r\nA creative and collaborative environment with talented game developers, designers, and artists.\r\n\r\nOpportunities for career advancement within the gaming industry.\r\n\r\nTeam-building activities, game jams, and company events.\r\n\r\nAccess to gaming perks and discounts.', 'Gameplay Design: Develop gameplay mechanics, systems, and interactions that are fun, engaging, and balanced. Define core game loops, challenges, and reward structures.\r\n\r\nLevel Design: Design and build levels, environments, and worlds that enhance the game’s narrative and gameplay. Ensure that levels provide an enjoyable and progressively challenging experience for players.\r\n\r\nStorytelling: Collaborate with narrative designers to integrate compelling stories and characters into the game, enhancing immersion and player engagement.\r\n\r\nPrototyping: Create and iterate on game prototypes to test new ideas, mechanics, and features. Use feedback from playtests to refine and improve designs.\r\n\r\nUser Experience (UX): Ensure that the game’s user interface (UI) and interactions are intuitive, clear, and supportive of the gameplay experience.\r\n\r\nBalancing and Tuning: Work with developers to balance game mechanics and fine-tune difficulty, progression, and rewards to provide an optimal player experience.\r\n\r\nCollaboration: Collaborate with artists, programmers, sound designers, and other team members to ensure the seamless integration of assets and mechanics into the final game.\r\n\r\nPlayer Feedback: Analyze player feedback and data to identify areas for improvement and iterate on game design.\r\n\r\nDocumentation: Create and maintain clear design documentation to communicate ideas, systems, and features with the development team.\r\n\r\nGame Testing: Participate in internal and external playtests, gather feedback, and analyze gameplay data to ensure the game’s success.', 'Bachelor’s degree in Game Design, Computer Science, Interactive Media, or a related field, or equivalent practical experience.\r\n\r\nProven experience as a Game Designer or in a similar role, with a portfolio or demonstrable work on game projects.\r\n\r\nStrong understanding of game mechanics, gameplay systems, and design principles.\r\n\r\nExperience with level design, including world-building, pacing, and challenge creation.\r\n\r\nProficiency in game design tools (e.g., Unity, Unreal Engine, GameMaker) and understanding of game engines.\r\n\r\nAbility to create and prototype game systems using scripting languages (e.g., C#, Lua, Python).\r\n\r\nA good understanding of player psychology, player progression, and reward systems.\r\n\r\nExcellent problem-solving skills and the ability to think critically about game mechanics and player experience.\r\n\r\nStrong communication skills and the ability to collaborate with multidisciplinary teams.\r\n\r\nPassion for video games, with a deep understanding of various game genres and trends.', 'game,design', '1', 'gamerz', 'odisa', 'ww.gamerz.com', 1, 0, '2025-04-30 08:58:46', '2025-04-30 08:58:46'),
(31, 'Medical Coder', 5, 4, 14, 10, '10.3k', 'surat', 'Medical Coders review clinical documents and assign standard codes to diagnoses and procedures for billing and insurance purposes.', 'Work-from-home options (in many cases)\r\n\r\nConsistent work hours (day shifts)\r\n\r\nJob stability in a growing field\r\n\r\nHealth insurance and paid leave\r\n\r\nOpportunities for advancement into coding auditing or management', 'Analyze patient records and assign appropriate codes (ICD-10, CPT)\r\n\r\nEnsure compliance with medical coding guidelines and laws\r\n\r\nCollaborate with healthcare providers for accurate documentation\r\n\r\nSubmit claims to insurance companies\r\n\r\nHandle rejected claims and make necessary corrections', 'Certification (e.g., CPC – Certified Professional Coder)\r\n\r\nKnowledge of anatomy, physiology, and medical terminology\r\n\r\nDetail-oriented and good with numbers\r\n\r\nComputer proficiency', 'medical,nurse', '1', 'nirma hospital', 'surat', NULL, 1, 1, '2025-04-30 09:02:48', '2025-04-30 21:50:00'),
(32, 'Registered Nurse (RN)', 5, 2, 14, 20, '15000', 'uttar pradesh', 'A Registered Nurse provides patient care, educates patients and the public about various health conditions, and offers emotional support to patients and their families.', 'Competitive salary and overtime pay\r\n\r\nHealth and dental insurance\r\n\r\nFlexible scheduling or shift choices\r\n\r\nOpportunities for specialization and career growth\r\n\r\nRetirement plans and paid time off', 'Monitor patient health and record signs and symptoms\r\n\r\nAdminister medications and treatments\r\n\r\nOperate medical equipment\r\n\r\nCollaborate with doctors and healthcare teams\r\n\r\nEducate patients about ongoing health management', 'Bachelor’s or Associate’s Degree in Nursing (BSN or ADN)\r\n\r\nPassing the NCLEX-RN exam\r\n\r\nState license to practice as an RN\r\n\r\nClinical experience during training', 'nurse,medical ,hospital', '1', 'nirma hospital', 'Uttar pradesh', NULL, 1, 1, '2025-04-30 09:05:12', '2025-04-30 21:49:37'),
(33, 'senoir executive', 1, 5, 3, 1, '50k', 'jaipur', 'dummpy', 'jvbskjh', 'bjdhbjsch', 'b sdvjh', 'executive', '1', 'bjdfhb', 'jaipur', 'www.ttech.com', 1, 1, '2025-04-30 22:04:11', '2025-04-30 22:11:29');

-- --------------------------------------------------------

--
-- Table structure for table `job_applications`
--

CREATE TABLE `job_applications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `job_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `employer_id` bigint(20) UNSIGNED NOT NULL,
  `applied_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `cover_letter` text DEFAULT NULL,
  `resume` varchar(255) DEFAULT NULL,
  `expected_salary` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `job_applications`
--

INSERT INTO `job_applications` (`id`, `job_id`, `user_id`, `employer_id`, `applied_date`, `created_at`, `updated_at`, `cover_letter`, `resume`, `expected_salary`) VALUES
(5, 24, 2, 3, '2025-04-14 03:58:39', '2025-04-14 03:58:39', '2025-04-14 03:58:39', NULL, NULL, NULL),
(7, 25, 1, 14, '2025-04-30 09:42:22', '2025-04-30 09:42:22', '2025-04-30 09:42:22', 'cover letter', 'resumes/hTdQwsY5krTPwEIsWYyBLCLoPmw8mJD9fFxRAvIA.pdf', 20.00),
(8, 24, 14, 3, '2025-04-30 10:11:20', '2025-04-30 10:11:20', '2025-04-30 10:11:20', 'helo', 'resumes/s1z6L5CA2XuGWQQM5LZUZBRpH3fiCfWZvdpT9soO.pdf', NULL),
(9, 32, 2, 14, '2025-04-30 21:51:21', '2025-04-30 21:51:21', '2025-04-30 21:51:21', 'hello', 'resumes/zmRNB4kA87Bp0SSHJMv0A76ymXIhPo5XS2C0ZHIe.pdf', 5.00);

-- --------------------------------------------------------

--
-- Table structure for table `job_types`
--

CREATE TABLE `job_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `job_types`
--

INSERT INTO `job_types` (`id`, `name`, `status`, `created_at`, `updated_at`) VALUES
(1, 'intership', 1, '2025-03-19 11:50:31', '2025-03-19 11:50:31'),
(2, 'Full Time', 1, '2025-03-19 11:50:31', '2025-03-19 11:50:31'),
(3, 'Contract', 1, '2025-03-19 11:50:31', '2025-03-19 11:50:31'),
(4, 'Part Time', 1, '2025-03-19 11:50:31', '2025-03-19 11:50:31'),
(5, 'freelance', 1, '2025-03-19 11:50:31', '2025-03-19 11:50:31');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '2025_03_19_155743_create_categories_table', 1),
(4, '2025_03_19_155833_create_job_types_table', 1),
(5, '2025_03_19_155932_create_jobs_table', 1),
(6, '2025_03_23_082050_alter_jobs_table', 2),
(7, '2025_04_05_051047_create_job_applications_table', 3),
(8, '2025_04_07_155841_create_saved_jobs_table', 4),
(9, '2025_04_11_121929_alter_users_table', 5),
(10, '2025_04_13_180241_add_resume_to_job_applications_table', 6),
(11, '2025_04_14_093751_add_fields_to_job_applications_table', 7);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `saved_jobs`
--

CREATE TABLE `saved_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `job_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `saved_jobs`
--

INSERT INTO `saved_jobs` (`id`, `job_id`, `user_id`, `created_at`, `updated_at`) VALUES
(5, 26, 1, '2025-04-30 09:43:58', '2025-04-30 09:43:58'),
(6, 27, 1, '2025-04-30 09:44:06', '2025-04-30 09:44:06'),
(7, 32, 2, '2025-04-30 21:50:45', '2025-04-30 21:50:45'),
(8, 24, 2, '2025-04-30 22:07:49', '2025-04-30 22:07:49');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `designation` varchar(255) DEFAULT NULL,
  `mobile` varchar(255) DEFAULT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `image`, `designation`, `mobile`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Toshita patel', 'toshitapatel91@gmail.com', NULL, '$2y$12$3g1KOM0XdV9bP0y3fJnWy.lrMQbeaeQMayBcCkP67sCd.gU8pxzoS', '1-1742443473-jpeg', NULL, NULL, 'user', NULL, '2025-03-19 12:19:14', '2025-04-07 12:40:23'),
(2, 'fatema momin', 'fatema112@gmail.com', NULL, '$2y$12$Dma8vcvxvZi9Uy.N/4oHZO6IdqDUb.mEYh9qSXCadQ7U8UQREyedq', '2-1746025785-png', NULL, NULL, 'admin', NULL, '2025-03-23 12:15:44', '2025-04-30 09:39:45'),
(3, 'nidhi jain', 'nidhi88@gmail.com', NULL, '$2y$12$S2QEYCUw7/mDX/S9x4Kgo.jLsbteJJlTYzx49/tFYavjYdcVtxqqa', '3-1746070529-jpg', 'software developer', '9786453245', 'user', NULL, '2025-03-23 12:16:36', '2025-04-30 22:05:30'),
(5, 'Cleta Robel', 'reyes.padberg@example.net', '2025-04-11 08:13:50', '$2y$12$7zHjElwKBJzZIUHo972OJuQYtQH9d59ee0/b2PkNYB6EJKTZrzALG', NULL, NULL, '12346', 'user', 'KYUcolg3Os', '2025-04-11 08:13:50', '2025-04-30 22:10:45'),
(7, 'Jarred Mann', 'tromp.mackenzie@example.com', '2025-04-11 08:13:50', '$2y$12$7zHjElwKBJzZIUHo972OJuQYtQH9d59ee0/b2PkNYB6EJKTZrzALG', NULL, NULL, NULL, 'user', 'TjsouxrJ7p', '2025-04-11 08:13:50', '2025-04-11 08:13:50'),
(8, 'Prof. Darwin Medhurst', 'cyrus.dietrich@example.com', '2025-04-11 08:13:50', '$2y$12$7zHjElwKBJzZIUHo972OJuQYtQH9d59ee0/b2PkNYB6EJKTZrzALG', NULL, NULL, NULL, 'user', 'R5IpAFkW7z', '2025-04-11 08:13:50', '2025-04-11 08:13:50'),
(9, 'Dulce Nolan', 'connie.harber@example.org', '2025-04-11 08:13:50', '$2y$12$7zHjElwKBJzZIUHo972OJuQYtQH9d59ee0/b2PkNYB6EJKTZrzALG', NULL, NULL, NULL, 'user', 'bOBMFR7hoF', '2025-04-11 08:13:50', '2025-04-11 08:13:50'),
(10, 'Prof. Norris Beer PhD', 'anais94@example.com', '2025-04-11 08:13:50', '$2y$12$7zHjElwKBJzZIUHo972OJuQYtQH9d59ee0/b2PkNYB6EJKTZrzALG', NULL, NULL, NULL, 'user', '6IB1CSK8XD', '2025-04-11 08:13:50', '2025-04-11 08:13:50'),
(11, 'Roderick Jaskolski', 'tolson@example.net', '2025-04-11 08:13:50', '$2y$12$7zHjElwKBJzZIUHo972OJuQYtQH9d59ee0/b2PkNYB6EJKTZrzALG', NULL, NULL, NULL, 'user', 'L91ymc2evH', '2025-04-11 08:13:50', '2025-04-11 08:13:50'),
(12, 'Elmore Von', 'dedric.bernier@example.com', '2025-04-11 08:13:50', '$2y$12$7zHjElwKBJzZIUHo972OJuQYtQH9d59ee0/b2PkNYB6EJKTZrzALG', NULL, NULL, NULL, 'user', '1VQNrqfVNY', '2025-04-11 08:13:50', '2025-04-11 08:13:50'),
(13, 'Nikko O\'Conner', 'maggio.edyth@example.com', '2025-04-11 08:13:50', '$2y$12$7zHjElwKBJzZIUHo972OJuQYtQH9d59ee0/b2PkNYB6EJKTZrzALG', NULL, NULL, NULL, 'user', 'ErX4FLPZVo', '2025-04-11 08:13:50', '2025-04-11 08:13:50'),
(14, 'mansi panchal', 'mansipanchal@gmail.com', NULL, '$2y$12$MuwN5Uj910jC5Hl1ln.vJ.WMehOUeyUxjMBX1dV3crs49Y4GdvRDq', '14-1746021034-png', 'manager', '9783165851', 'user', NULL, '2025-04-30 08:18:23', '2025-04-30 08:21:07');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_category_id_foreign` (`category_id`),
  ADD KEY `jobs_job_type_id_foreign` (`job_type_id`);

--
-- Indexes for table `job_applications`
--
ALTER TABLE `job_applications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `job_applications_job_id_foreign` (`job_id`),
  ADD KEY `job_applications_user_id_foreign` (`user_id`),
  ADD KEY `job_applications_employer_id_foreign` (`employer_id`);

--
-- Indexes for table `job_types`
--
ALTER TABLE `job_types`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `saved_jobs`
--
ALTER TABLE `saved_jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `saved_jobs_job_id_foreign` (`job_id`),
  ADD KEY `saved_jobs_user_id_foreign` (`user_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `job_applications`
--
ALTER TABLE `job_applications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `job_types`
--
ALTER TABLE `job_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `saved_jobs`
--
ALTER TABLE `saved_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `jobs`
--
ALTER TABLE `jobs`
  ADD CONSTRAINT `jobs_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `jobs_job_type_id_foreign` FOREIGN KEY (`job_type_id`) REFERENCES `job_types` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `job_applications`
--
ALTER TABLE `job_applications`
  ADD CONSTRAINT `job_applications_employer_id_foreign` FOREIGN KEY (`employer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `job_applications_job_id_foreign` FOREIGN KEY (`job_id`) REFERENCES `jobs` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `job_applications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `saved_jobs`
--
ALTER TABLE `saved_jobs`
  ADD CONSTRAINT `saved_jobs_job_id_foreign` FOREIGN KEY (`job_id`) REFERENCES `jobs` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `saved_jobs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
