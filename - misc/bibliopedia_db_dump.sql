-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 20, 2026 at 09:39 PM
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
-- Database: `bibliopedia`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_users`
--

CREATE TABLE `admin_users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin_users`
--

INSERT INTO `admin_users` (`id`, `username`, `password`, `created_at`) VALUES
(1, 'admin', '$2y$10$HWQ386dxZ6kSvFNk.nlQ8uVOJHwecBYic84Z/dpCceU3nuoQQmfge', '2026-04-15 06:46:35');

-- --------------------------------------------------------

--
-- Table structure for table `authors`
--

CREATE TABLE `authors` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `bio` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `authors`
--

INSERT INTO `authors` (`id`, `name`, `bio`, `image`, `created_at`) VALUES
(1, 'Henry Gray', 'An English anatomist and surgeon (1827–1861). He is most famous for publishing Gray\'s Anatomy, which remains a standard reference for medical students over 160 years later. He died tragically young from smallpox at age 34.', 'Henry_Gray.jpg', '2026-04-15 06:46:35'),
(2, 'Richard Dawkins', 'A British evolutionary biologist and ethologist (b. 1941). He rose to fame for his gene-centered view of evolution and later became a leading figure in the \"New Atheism\" movement, known for his rigorous scientific advocacy.', 'Richard_Dawkins.jpg', '2026-04-15 06:46:35'),
(3, 'Siddhartha Mukherjee', 'An Indian-American physician, biologist, and oncologist (b. 1970). He is a professor at Columbia University and won the Pulitzer Prize for his work in making the complex history of cancer accessible to the public.', 'Siddhartha_Mukherjee.jpg', '2026-04-15 06:46:35'),
(4, 'Robert C. Martin', 'Commonly known as \"Uncle Bob\" (b. 1952), he is a massive figure in the software engineering world. He was one of the authors of the Agile Manifesto and has spent decades teaching clean coding practices and software craftsmanship.', 'Robert_C._Martin.jpg', '2026-04-15 06:46:35'),
(5, 'Stephen Hawking', 'An English theoretical physicist and cosmologist (1942–2018). Despite battling ALS for most of his life, he transformed our understanding of black holes and the Big Bang, becoming a global icon of scientific curiosity.', 'Stephen_Hawking.jpg', '2026-04-15 06:46:35'),
(6, 'Rebecca Skloot', 'An American science writer (b. 1972) who specializes in narrative non-fiction. She spent over a decade researching the story of Henrietta Lacks, bridging the gap between complex cell biology and human civil rights.', 'Rebecca_Skloot.jpg', '2026-04-15 06:46:35'),
(7, 'Harold Abelson & Gerald Jay Sussman', 'Both are esteemed professors of Electrical Engineering and Computer Science at MIT (b. 1947). They are founding directors of the Creative Commons and have shaped how computer science is taught globally.', 'Harold_Abelson_&_Gerald_Jay_Sussman.jpg', '2026-04-15 06:46:35'),
(8, 'Brian Kernighan & Dennis Ritchie', 'Computer science pioneers who worked at Bell Labs. Ritchie (1941–2011) created the C programming language and co-developed Unix; Kernighan (b. 1942) co-authored the first book on C and contributed to many Unix tools.', 'Brian_Kernighan_&_Dennis_Ritchie.jpg', '2026-04-15 06:46:35'),
(9, 'Rachel Carson', 'An American marine biologist and conservationist (1907–1964). Her writing is credited with advancing the global environmental movement by shifting public opinion on the safety of chemical pesticides.', 'Rachel_Carson.jpg', '2026-04-15 06:46:35'),
(10, 'Daniel Kahneman', 'An Israeli-American psychologist and economist (1934–2024). He won the Nobel Prize in Economic Sciences for his work on the psychology of judgment and decision-making.', 'Daniel_Kahneman.jpg', '2026-04-15 06:46:35'),
(11, 'George Orwell', 'The pen name of Eric Blair (1903–1950), an English novelist and critic. His work is characterized by lucid prose and a biting opposition to totalitarianism, deeply influenced by his experiences in the Spanish Civil War.', 'George_Orwell.jpg', '2026-04-15 06:46:35'),
(12, 'Harper Lee', 'An American novelist (1926–2016) known almost exclusively for To Kill a Mockingbird. She was awarded the Presidential Medal of Freedom for her contribution to literature.', 'Harper_Lee.jpg', '2026-04-15 06:46:35'),
(13, 'F. Scott Fitzgerald', 'An American novelist (1896–1940) widely regarded as one of the greatest writers of the 20th century. He was the quintessential chronicler of the \"Jazz Age,\" exploring themes of ambition and the American Dream.', 'F._Scott_Fitzgerald.jpg', '2026-04-15 06:46:35'),
(14, 'Jane Austen', 'An English novelist (1775–1817) known primarily for her six major novels, which critique and comment upon the British landed gentry at the end of the 18th century.', 'Jane_Austen.jpg', '2026-04-15 06:46:35'),
(15, 'Gabriel García Márquez', 'A Colombian novelist and journalist (1927–2014). Considered one of the most significant authors of the 20th century, he was a pioneer of \"Magical Realism\" and won the Nobel Prize in Literature in 1982.', 'Gabriel_Garcia_Marquez.jpg', '2026-04-15 06:46:35'),
(16, 'Toni Morrison', 'An American novelist (1931–2019) whose works are celebrated for their epic themes and vivid dialogue. She was the first African American woman to win the Nobel Prize in Literature.', 'Toni_Morrison.jpg', '2026-04-15 06:46:35'),
(17, 'J.D. Salinger', 'An American writer (1919–2010) who led a very private life. Following the massive success of The Catcher in the Rye, he retreated from public life but remained a massive influence on portrayals of adolescent angst.', 'J.D._Salinger.jpg', '2026-04-15 06:46:35'),
(18, 'Aldous Huxley', 'An English writer and philosopher (1894–1963). He was a member of the prominent Huxley family and spent his career exploring the intersection of science, mysticism, and social engineering.', 'Aldous_Huxley.jpg', '2026-04-15 06:46:35'),
(19, 'Mary Shelley', 'An English novelist (1797–1851) who wrote Frankenstein at age 19. She was a key figure in the Romantic movement and the daughter of philosopher William Godwin.', 'Mary_Shelley.jpg', '2026-04-15 06:46:35'),
(20, 'Chinua Achebe', 'A Nigerian novelist, poet, and critic (1930–2013). He is often called the \"father of modern African literature\" for his role in breaking the Western-centric narrative of the African continent.', 'Chinua_Achebe.jpg', '2026-04-15 06:46:35'),
(21, 'Yuval Noah Harari', 'An Israeli public intellectual and professor of history at the Hebrew University of Jerusalem (b. 1976). He specializes in world history and the macro-historical processes that shape human society.', 'Yuval_Noah_Harari.jpg', '2026-04-15 06:46:35'),
(22, 'Barbara Tuchman', 'An American historian and author (1912–1989). She won the Pulitzer Prize twice and was known for her ability to write history with the narrative drive of a novel.', 'Barbara_Tuchman.jpg', '2026-04-15 06:46:35'),
(23, 'Peter Frankopan', 'A British historian and professor at Oxford University (b. 1971). He is an expert on the history of the Mediterranean, the Middle East, and Central Asia.', 'Peter_Frankopan.jpg', '2026-04-15 06:46:35'),
(24, 'Jared Diamond', 'An American geographer, historian, and ornithologist (b. 1937). His work focuses on how environmental and geographical factors shape the fate of human societies.', 'Jared_Diamond.jpg', '2026-04-15 06:46:35'),
(25, 'Anne Frank', 'A German-Dutch girl of Jewish heritage (1929–1945). Her diary, written while hiding from the Nazis, became a worldwide symbol of the human cost of the Holocaust.', 'Anne_Frank.jpg', '2026-04-15 06:46:35'),
(26, 'Tom Standage', 'A British journalist and author (b. 1969). He serves as the deputy editor of The Economist and is famous for his histories that look at how food and technology change society.', 'Tom_Standage.jpg', '2026-04-15 06:46:35'),
(27, 'Dee Brown', 'An American novelist and historian (1908–2002). He worked as a librarian for much of his life and documented the often-neglected history of Native Americans.', 'Dee_Brown.jpg', '2026-04-15 06:46:35'),
(28, 'Doris Kearns Goodwin', 'An American biographer and historian (b. 1943). She is a former White House intern under Lyndon B. Johnson and one of the most respected chroniclers of U.S. presidential history.', 'Doris_Kearns_Goodwin.jpg', '2026-04-15 06:46:35'),
(29, 'Tim Marshall', 'A British journalist and author (b. 1959) specializing in foreign affairs. He spent decades as a foreign correspondent, informing his deep understanding of how geography dictates global conflict.', 'Tim_Marshall.jpg', '2026-04-15 06:46:35'),
(30, 'Tony Judt', 'A British-American historian (1948–2010) who specialized in European history. He was a prominent public intellectual and founder of the Remarque Institute at NYU.', 'Tony_Judt.jpg', '2026-04-15 06:46:35'),
(31, 'Steven D. Levitt & Stephen J. Dubner', 'Levitt (b. 1967) is a renowned economist at the University of Chicago; Dubner (b. 1963) is a journalist. Together they popularized \"data-driven\" storytelling applying economic principles to everyday social anomalies.', 'Steven_Levitt.jpg', '2026-04-15 06:46:35'),
(32, 'Malcolm Gladwell', 'A Canadian journalist and staff writer for The New Yorker (b. 1963). He is famous for books that find hidden patterns in sociology and psychology, often challenging how we view \"success.\"', 'Malcolm_Gladwell.jpg', '2026-04-15 06:46:35'),
(33, 'Susan Cain', 'An American writer and lecturer (b. 1968). Formerly a corporate lawyer, she left the legal world to research introversion, sparking a global conversation about the power of quiet temperaments.', 'Susan_Cain.jpg', '2026-04-15 06:46:35'),
(34, 'Michelle Alexander', 'An American writer, civil rights advocate, and legal scholar (b. 1967). Her work focuses on the intersection of race and the law, specifically the systemic issues within the U.S. prison system.', 'Michelle_Alexander.jpg', '2026-04-15 06:46:35'),
(35, 'Matthew Desmond', 'An American sociologist at Princeton University (b. 1979). He was awarded a MacArthur \"Genius\" Grant for his ethnographic work on poverty and housing.', 'Matthew_Desmond.jpg', '2026-04-15 06:46:35'),
(36, 'Steven Pinker', 'A Canadian-American cognitive psychologist and linguist at Harvard (b. 1954). He is a prominent public intellectual who advocates for Enlightenment values and uses data to track human progress.', 'Steven_Pinker.jpg', '2026-04-15 06:46:35'),
(37, 'Hans Rosling', 'A Swedish physician, academic, and statistician (1948–2017). He co-founded the Gapminder Foundation and became famous for TED talks that used data to debunk myths about global development.', 'Hans_Rosling.jpg', '2026-04-15 06:46:35'),
(38, 'Richard H. Thaler & Cass R. Sunstein', 'Thaler (b. 1945) is a Nobel-winning economist known as the father of behavioral economics. Sunstein (b. 1954) is the most-cited law professor in the United States; together they influenced global public policy.', 'Richard_Thaler.jpg', '2026-04-15 06:46:35'),
(39, 'Caroline Criado Pérez', 'A British feminist activist and journalist (b. 1984). She is known for campaigns to put women on banknotes and for her exhaustive research into the \"gender data gap.\"', 'Caroline_Criado_Perez.jpg', '2026-04-15 06:46:35'),
(40, 'John Berger', 'An English art critic, novelist, and painter (1926–2017). He was a Marxist intellectual who fundamentally changed how the public perceives ideology and the \"male gaze\" within classical art.', 'John_Berger.jpg', '2026-04-15 06:46:35'),
(41, 'E.H. Gombrich', 'An Austrian-born art historian (1909–2001) who spent most of his working life in the UK. He is credited with making art history accessible to millions of non-experts.', 'E.H._Gombrich.jpg', '2026-04-15 06:46:35'),
(42, 'Susan Sontag', 'An American writer, philosopher, and political activist (1933–2004). She was a dominant figure in 20th-century intellectual life, writing profoundly on photography, culture, and media.', 'Susan_Sontag.jpg', '2026-04-15 06:46:35'),
(43, 'Shea Serrano', 'An American author and journalist (b. 1981). He began as a teacher before becoming a prominent writer for The Ringer, known for his humorous approach to sports and movie analysis.', 'Shea_Serrano.jpg', '2026-04-15 06:46:35'),
(44, 'Alain de Botton', 'A Swiss-born British philosopher and author (b. 1969). He founded \"The School of Life\" and is known for books that apply philosophical concepts to modern themes like travel and architecture.', 'Alain_de_Botton.jpg', '2026-04-15 06:46:35'),
(45, 'Anthony Bourdain', 'An American celebrity chef, author, and travel documentarian (1956–2018). He moved from the professional kitchen to the screen, using food to explore the common humanity of different cultures.', 'Anthony_Bourdain.jpg', '2026-04-15 06:46:35'),
(46, 'Bob Dylan', 'An American singer-songwriter and artist (b. 1941). Often called the \"voice of a generation,\" his lyrical work earned him the Nobel Prize in Literature.', 'Bob_Dylan.jpg', '2026-04-15 06:46:35'),
(47, 'David Byrne', 'A Scottish-American musician and founding member of the Talking Heads (b. 1952). He is a multi-disciplinary artist who explores the intersection of music, urban planning, and technology.', 'David_Byrne.jpg', '2026-04-15 06:46:35'),
(48, 'Steven Pressfield', 'An American author of historical fiction and non-fiction (b. 1943). He is best known in the creative community for his theories on \"Resistance\" and the discipline required to maintain a creative life.', 'Steven_Pressfield.jpg', '2026-04-15 06:46:35'),
(49, 'Walter Isaacson', 'An American author and journalist (b. 1952). He has served as the CEO of the Aspen Institute and is arguably the world\'s most famous biographer of scientific and creative geniuses.', 'Walter_Isaacson.jpg', '2026-04-15 06:46:35'),
(50, 'Marcus Aurelius', 'A Roman Emperor and the last of the \"Five Good Emperors\" (121–180 AD). He practiced Stoicism and wrote his Meditations as a personal exercise in self-improvement while on military campaigns.', 'Marcus_Aurelius.jpg', '2026-04-15 06:46:35'),
(51, 'Plato', 'An Athenian philosopher and founder of the Academy (~427–347 BC). He was a student of Socrates and teacher of Aristotle, helping to lay the foundations of Western philosophy.', 'Plato.jpg', '2026-04-15 06:46:35'),
(52, 'Viktor Frankl', 'An Austrian neurologist, psychiatrist, and Holocaust survivor (1905–1997). His experiences in the camps led him to develop Logotherapy, which focuses on the human drive to find meaning in life.', 'Viktor_Frankl.jpg', '2026-04-15 06:46:35'),
(53, 'Friedrich Nietzsche', 'A German philosopher (1844–1900) whose work has exerted a profound influence on modern intellectual history. He is known for his critiques of traditional religion and his questioning of objective truth.', 'Friedrich_Nietzsche.jpg', '2026-04-15 06:46:35'),
(54, 'William James', 'An American philosopher and psychologist (1842–1910). Often called the \"Father of American psychology,\" he was a leader of Pragmatism and a pioneer in the study of religious experience.', 'William_James.jpg', '2026-04-15 06:46:35'),
(55, '14th Dalai Lama & Howard C. Cutler', 'The 14th Dalai Lama (b. 1935) is the spiritual leader of Tibet and a Nobel Peace Prize laureate. Howard C. Cutler is a Western psychiatrist. Together they explored pathways to happiness.', '14th_Dalai_Lama_&_Howard_C._Cutler.jpg', '2026-04-15 06:46:35'),
(56, 'Jostein Gaarder', 'A Norwegian intellectual and author (b. 1952). He was a high school teacher before his novel Sophie\'s World became a global phenomenon in the 1990s.', 'Jostein_Gaarder.jpg', '2026-04-15 06:46:35'),
(57, 'Robert M. Pirsig', 'An American writer and philosopher (1928–2017). He worked as a technical writer before his philosophical novel Zen and the Art of Motorcycle Maintenance became a massive cultural touchstone.', 'Robert_M._Pirsig.jpg', '2026-04-15 06:46:35'),
(58, 'Irma S. Rombauer', 'An American homemaker (1877–1962) who self-published The Joy of Cooking after her husband\'s death. Her conversational style and clear instructions revolutionized home cooking in the United States.', 'Irma_S._Rombauer.jpg', '2026-04-15 06:46:35'),
(59, 'James Clear', 'An American author and speaker (b. 1986). He began as a weightlifter and blogger, building a massive audience by researching the science of habits and decision-making.', 'James_Clear.jpg', '2026-04-15 06:46:35'),
(60, 'William Strunk Jr. & E.B. White', 'Strunk (1869–1946) was a professor at Cornell; White (1899–1985) was his student who later became a famous author. White updated Strunk\'s classroom guide to create the world\'s most famous writing manual.', 'William_Strunk_Jr._&_E.B._White.jpg', '2026-04-15 06:46:35'),
(61, 'Dale Carnegie', 'An American writer and lecturer (1888–1955). He was a pioneer in the field of public speaking and self-improvement, teaching courses that helped people gain confidence in business and social settings.', 'Dale_Carnegie.jpg', '2026-04-15 06:46:35'),
(62, 'Marie Kondo', 'A Japanese organizing consultant and author (b. 1984). She began tidying as a side job while in college and eventually created the \"KonMari\" method, becoming a global icon of organized living.', 'Marie_Kondo.jpg', '2026-04-15 06:46:35'),
(63, 'David Allen', 'An American productivity consultant (b. 1945). He spent years exploring different management styles before creating the \"Getting Things Done\" (GTD) methodology, now used by millions worldwide.', 'David_Allen.jpg', '2026-04-15 06:46:35'),
(64, 'Tim Ferriss', 'An American entrepreneur and podcaster (b. 1977). He is known for \"lifestyle design\" and his \"4-Hour\" book series, which focuses on deconstructing complex skills into manageable steps.', 'Tim_Ferriss.jpg', '2026-04-15 06:46:35'),
(65, 'Matthew Walker', 'A British scientist and professor of neuroscience and psychology at UC Berkeley (b. 1973). He is one of the world\'s leading experts on the science of sleep.', 'Matthew_Walker.jpg', '2026-04-15 06:46:35'),
(66, 'Napoleon Hill', 'An American self-help author (1883–1970). He is widely considered the father of the modern success movement, having studied the habits of millionaires.', 'Napoleon_Hill.jpg', '2026-04-15 06:46:35'),
(67, 'Samin Nosrat', 'An American chef, cookbook author, and TV host (b. 1979). She began her career at the legendary restaurant Chez Panisse and is celebrated for teaching the fundamental principles of good food.', 'Samin_Nosrat.jpg', '2026-04-15 06:46:35');

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` int(11) NOT NULL,
  `title` varchar(250) NOT NULL,
  `author_id` int(11) NOT NULL,
  `publish_year` year(4) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `category_id` int(11) NOT NULL,
  `library_id` int(11) NOT NULL,
  `cover_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `title`, `author_id`, `publish_year`, `description`, `category_id`, `library_id`, `cover_image`, `created_at`) VALUES
(1, 'Gray\'s Anatomy', 1, '0000', 'This is arguably the most iconic medical textbook in history, providing an exhaustive look at the human body. It covers everything from the skeletal structure to the nervous system with incredible precision. The illustrations are legendary for their detail and clarity. It has been revised many times to keep up with modern surgical techniques. Students and professionals still refer to its fundamental anatomical descriptions.', 2, 1, 'Science_Tech_Grays_Anatomy.jpg', '2026-04-15 06:46:35'),
(2, 'The Selfish Gene', 2, '1976', 'This book revolutionized how we look at biology by shifting the focus from the organism to the gene. It explains complex evolutionary theories in a way that is accessible to the general public. Dawkins introduces the concept of the \"meme,\" which has since become a staple of internet culture. The text explores how genes \"strive\" to replicate themselves across generations. It challenges the idea of group selection in favor of individual genetic survival.', 2, 2, 'Science_Tech_The_Selfish_Gene.jpg', '2026-04-15 06:46:35'),
(3, 'The Emperor of All Maladies', 3, '2010', 'A \"biography\" of cancer, this book blends history, science, and personal narrative to explain the disease. It tracks the origins of oncology from ancient Egypt to modern laboratories. Mukherjee explains the biological mechanisms of cell mutation in poetic yet scientific terms. It won the Pulitzer Prize for its ability to humanize a terrifying subject. It is a must-read for anyone interested in the intersection of humanity and science.', 2, 3, 'Science_Tech_The_Emperor_of_All_Maladies.jpg', '2026-04-15 06:46:35'),
(4, 'Clean Code', 4, '2008', 'A foundational text for software engineers focusing on the craftsmanship of writing code. It argues that code is read far more often than it is written, so clarity is paramount. Martin provides practical examples of how to refactor messy code into something elegant. The book covers naming conventions, function structure, and the importance of testing. It is considered essential reading for anyone moving from \"student\" to \"professional\" developer.', 2, 4, 'Science_Tech_Clean_Code.jpg', '2026-04-15 06:46:35'),
(5, 'Brief Answers to the Big Questions', 5, '2018', 'Hawking\'s final book addresses the most profound questions facing humanity and the universe. He discusses the origins of the cosmos, the possibility of alien life, and the future of AI. The writing is clear and surprisingly witty, making complex physics feel approachable. It tackles whether time travel is possible and how we might colonize other planets. It serves as a legacy piece for one of the greatest minds of our time.', 2, 5, 'Science_Tech_Brief_Answers_to_the_Big_Questions.jpg', '2026-04-15 06:46:35'),
(6, 'The Immortal Life of Henrietta Lacks', 6, '2010', 'This book explores the collision between ethics, medicine, and race through the story of HeLa cells. Henrietta Lacks\' cells were taken without her knowledge and became vital to medical breakthroughs. The text investigates the scientific advancements made possible by these \"immortal\" cells. It also exposes the injustice faced by Lacks\' family, who remained in poverty while others profited. It is a powerful critique of the history of medical experimentation.', 2, 6, 'Science_Tech_The_Immortal_Life_of_Henrietta_Lacks.jpg', '2026-04-15 06:46:35'),
(7, 'Structure and Interpretation of Computer Programs', 7, '1984', 'Known as the \"Wizard Book,\" this is a classic text for understanding the soul of computing. It uses the Scheme language to teach fundamental concepts like abstraction and recursion. The book focuses on how to manage complexity in large-scale software systems. It is famous for its rigorous approach to the logic of programming. Many elite universities used this as their primary introductory CS text for decades.', 2, 1, 'Science_Tech_Structure_and_Interpretation_of_Computer_Programs.jpg', '2026-04-15 06:46:35'),
(8, 'The C Programming Language', 8, '1978', 'Often called \"K&R,\" this is the definitive guide to the C language, written by its creators. It is remarkably concise, proving that a technical manual doesn\'t need to be 1000 pages. The book introduced the world to the \"Hello, World!\" program. It covers data types, control flow, and memory management at a low level. It influenced the design of C++, Java, and Python significantly.', 2, 2, 'Science_Tech_The_C_Programming_Language.jpg', '2026-04-15 06:46:35'),
(9, 'Silent Spring', 9, '1962', 'This book is credited with launching the modern environmental movement by exposing the dangers of pesticides. Carson meticulously documented how DDT was entering the food chain and killing wildlife. She challenged the tech-optimism of the post-war era that ignored ecological consequences. The book faced intense backlash from the chemical industry but ultimately led to policy changes. It remains a powerful example of science communication affecting global law.', 2, 3, 'Science_Tech_Silent_Spring.jpg', '2026-04-15 06:46:35'),
(10, 'Thinking, Fast and Slow', 10, '2011', 'Written by a Nobel laureate, this book explains the two systems that drive the way we think. System 1 is fast, intuitive, and emotional; System 2 is slower, more deliberative, and logical. Kahneman reveals the many cognitive biases that lead us to make poor decisions. The book covers everything from loss aversion to the \"anchoring\" effect in negotiations. It is a masterclass in the science of human behavior.', 2, 4, 'Science_Tech_Thinking,_Fast_and_Slow.jpg', '2026-04-15 06:46:35'),
(11, '1984', 11, '1949', 'A dystopian masterpiece that defined the vocabulary of political surveillance and control. Set in a world of perpetual war, it follows Winston Smith as he tries to rebel against \"Big Brother.\" The book introduces concepts like \"Thoughtcrime,\" \"Doublethink,\" and \"Newspeak.\" It serves as a chilling warning about the dangers of totalitarianism and the erosion of truth. It remains one of the most frequently cited books in modern political discourse.', 1, 5, 'Fiction_1984.jpg', '2026-04-15 06:46:35'),
(12, 'To Kill a Mockingbird', 12, '1960', 'A classic of American literature that deals with the heavy themes of racial injustice and the loss of innocence. Told through the eyes of young Scout Finch, it follows her father, Atticus, as he defends a Black man. Atticus Finch has become an enduring symbol of moral integrity and quiet courage. The book is widely taught in schools for its lessons on empathy and perspective. It remains a deeply moving story about doing the right thing.', 1, 6, 'Fiction_To_Kill_a_Mockingbird.jpg', '2026-04-15 06:46:35'),
(13, 'The Great Gatsby', 13, '1925', 'A definitive portrait of the Jazz Age and the elusive nature of the American Dream. It follows the mysterious Jay Gatsby and his obsession with the wealthy, married Daisy Buchanan. The prose is celebrated for its lyrical beauty and evocative descriptions of 1920s excess. It critiques the idea that anyone can reinvent themselves through sheer willpower and money. It is often cited as one of the greatest novels ever written in English.', 1, 1, 'Fiction_The_Great_Gatsby.jpg', '2026-04-15 06:46:35'),
(14, 'Pride and Prejudice', 14, '0000', 'A sharp-witted social satire that examines the marriage market and class structures of Regency England. Elizabeth Bennet is one of literature\'s most beloved heroines for her intelligence and independence. Her complicated relationship with the wealthy Mr. Darcy is the prototype for the modern \"enemies-to-lovers\" trope. It remains incredibly popular and has been adapted into countless films and series. It is a masterclass in dialogue and character development.', 1, 2, 'Fiction_Pride_and_Prejudice.jpg', '2026-04-15 06:46:35'),
(15, 'One Hundred Years of Solitude', 15, '1967', 'The landmark novel of magical realism, telling the story of the Buendía family over seven generations. Set in the fictional town of Macondo, the narrative blends the supernatural with the mundane. It is an epic exploration of Latin American history, politics, and the cyclical nature of time. The prose is lush and imaginative, bringing to life a world where ghosts walk and gold turns to dust. It won the Nobel Prize and changed the landscape of world literature forever.', 1, 3, 'Fiction_One_Hundred_Years_of_Solitude.jpg', '2026-04-15 06:46:35'),
(16, 'Beloved', 16, '1987', 'A haunting and poetic novel that deals with the visceral trauma of slavery and its aftermath. Set after the Civil War, it tells the story of Sethe, a mother haunted by the ghost of her child. Morrison uses fragmented narrative and intense imagery to convey the psychological scars of bondage. The writing is incredibly powerful, winning both the Pulitzer Prize and a Nobel Prize for its author. It is a cornerstone of modern American fiction.', 1, 4, 'Fiction_Beloved.jpg', '2026-04-15 06:46:35'),
(17, 'The Catcher in the Rye', 17, '1951', 'The ultimate novel of adolescent rebellion and the search for authenticity in a \"phony\" world. Holden Caulfield, the teenage protagonist, wanders New York City after being expelled from prep school. His voice is cynical, humorous, and deeply lonely, capturing the angst of growing up. It explores the transition from childhood innocence to the complexities of adult life. It remains a polarizing but essential touchstone for young readers.', 1, 5, 'Fiction_The_Catcher_in_the_Rye.jpg', '2026-04-15 06:46:35'),
(18, 'Brave New World', 18, '1932', 'A prophetic vision of a future society where stability is achieved through genetic engineering and drugs. Unlike Orwell\'s 1984, Huxley\'s dystopia is built on pleasure, consumerism, and the loss of critical thought. It raises profound questions about the cost of a society without pain, art, or deep emotion. The book serves as a warning about the dangers of technocratic control and mass distraction. It is more relevant today than ever in our age of instant gratification.', 1, 6, 'Fiction_Brave_New_World.jpg', '2026-04-15 06:46:35'),
(19, 'Frankenstein', 19, '0000', 'Often considered the first true work of science fiction, it explores the dangers of \"playing God.\" Victor Frankenstein creates a living being from dead tissue, only to abandon it in horror. The \"monster\" is not born evil but becomes so through loneliness and the rejection of society. It touches on themes of scientific ethics, the beauty of nature, and the need for human connection. Shelley wrote the book when she was only nineteen, creating an enduring cultural myth.', 1, 1, 'Fiction_Frankenstein.jpg', '2026-04-15 06:46:35'),
(20, 'Things Fall Apart', 20, '1958', 'A foundational work of modern African literature that portrays the collision of traditional Igbo culture and British colonialism. It follows Okonkwo, a strong and wealthy leader who struggles to adapt to a changing world. The first half details the rich customs and social structures of pre-colonial Nigeria. Achebe wrote the book to reclaim the African narrative from Western writers who misunderstood it. It is a powerful, clear-eyed look at the complexities of cultural identity.', 1, 2, 'Fiction_Things_Fall_Apart.jpg', '2026-04-15 06:46:35'),
(21, 'Sapiens: A Brief History of Humankind', 21, '2011', 'This book tracks the journey of our species from insignificant apes to the rulers of the planet. Harari focuses on the \"Cognitive Revolution\" and how shared myths like money and religion allowed humans to cooperate. It challenges many assumptions about progress, suggesting the Agricultural Revolution might have been a \"trap.\" The book has become a global phenomenon for its ability to synthesize complex ideas. It forces readers to think about the future of our species in a new light.', 3, 3, 'History_Sapiens:_A_Brief_History_of_Humankind.jpg', '2026-04-15 06:46:35'),
(22, 'The Guns of August', 22, '1962', 'A gripping account of the first month of World War I, focusing on the decisions that led to the conflict. Tuchman describes the diplomatic failures, military egos, and logistical errors that plunged Europe into chaos. It argues that the war was not inevitable but was caused by a series of avoidable blunders. President John F. Kennedy famously drew lessons from this book during the Cuban Missile Crisis. The prose is so engaging it reads like a thriller rather than a dry history text.', 3, 4, 'History_The_Guns_of_August.jpg', '2026-04-15 06:46:35'),
(23, 'The Silk Roads', 23, '2015', 'This book offers a \"new history of the world\" by shifting the focus away from Europe and toward the East. It explores how trade routes through Central Asia linked the Roman and Chinese empires. Frankopan argues that the center of the world has always been where East and West meet. The narrative covers everything from the spread of religion and the Black Death to modern oil politics. It is essential for understanding the current geopolitical shift toward Asia.', 3, 5, 'History_The_Silk_Roads.jpg', '2026-04-15 06:46:35'),
(24, 'Guns, Germs, and Steel', 24, '1997', 'Diamond attempts to answer why some civilizations became powerful while others were conquered. He argues that the answer lies in geography and environment, not in any inherent biological superiority. It explains how the east-west axis of Eurasia allowed for the easy spread of technology and immunity to diseases. This work won the Pulitzer Prize and sparked intense debate among historians. It is a cornerstone of environmental history and global studies.', 3, 6, 'History_Guns,_Germs,_and_Steel.jpg', '2026-04-15 06:46:35'),
(25, 'The Diary of a Young Girl', 25, '1947', 'A primary source document that has become the most famous account of the Holocaust. Written while Anne was in hiding from the Nazis in Amsterdam, it captures the everyday life of a teenager in extraordinary circumstances. The diary records her hopes, fears, and frustrations with her family and the world. It is a heartbreakingly human look at a historical tragedy through the eyes of a single person. It is an essential historical record and a deeply personal piece of literature.', 3, 1, 'History_The_Diary_of_a_Young_Girl.jpg', '2026-04-15 06:46:35'),
(26, 'A History of the World in 6 Glasses', 26, '2005', 'This unique history book uses six drinks—beer, wine, spirits, coffee, tea, and cola—to tell the story of civilization. Each drink represents a different era, from the dawn of agriculture to the rise of global capitalism. Standage explains how beer fueled the building of pyramids and how coffee sparked the Enlightenment. It is a fun, accessible way to learn about economics, technology, and social changes. It\'s highly recommended for those who find traditional history books too dense.', 3, 2, 'History_A_History_of_the_World_in_6_Glasses.jpg', '2026-04-15 06:46:35'),
(27, 'Bury My Heart at Wounded Knee', 27, '1970', 'A groundbreaking history of the American West told from the perspective of Native Americans. It documents the systematic destruction of indigenous cultures and the broken treaties of the 19th century. Brown uses tribal records and eyewitness accounts to tell a story that had been largely ignored. The writing is somber, respectful, and meticulously researched. It remains a vital text for understanding the foundations of the United States.', 3, 3, 'History_Bury_My_Heart_at_Wounded_Knee.jpg', '2026-04-15 06:46:35'),
(28, 'Team of Rivals', 28, '2005', 'A massive biography of Abraham Lincoln that focuses on his political genius and his unusual cabinet. Lincoln filled his inner circle with the very men who had run against him for the presidency. The book explores how he managed these clashing egos to win the Civil War and abolish slavery. It is widely considered one of the best presidential biographies ever written. It offers timeless lessons on leadership, empathy, and strategic thinking.', 3, 4, 'History_Team_of_Rivals.jpg', '2026-04-15 06:46:35'),
(29, 'Prisoners of Geography', 29, '2015', 'This book explains global politics through the lens of physical geography—mountains, rivers, and plains. Marshall argues that the decisions of world leaders are often dictated by the land they occupy. He covers ten maps that explain everything from Russia\'s fear of the European plain to China\'s naval strategy. It is an excellent introduction to geopolitics for those who want to understand current world conflicts. It helps readers see the world as a physical stage where history plays out.', 3, 5, 'History_Prisoners_of_Geography.jpg', '2026-04-15 06:46:35'),
(30, 'Postwar: A History of Europe Since 1945', 30, '2005', 'A comprehensive and brilliant history of Europe\'s recovery and transformation after World War II. Judt covers both Western and Eastern Europe, explaining how the continent moved from ruins to prosperity. The book deals with the Cold War, the fall of Communism, and the creation of the European Union. Judt is not afraid to offer strong opinions on the political failures of the era. This is the definitive text on late 20th-century European history.', 3, 6, 'History_Postwar:_A_History_of_Europe_Since_1945.jpg', '2026-04-15 06:46:35'),
(31, 'Freakonomics', 31, '2005', 'This book explores the \"hidden side of everything\" by applying economic theory to diverse subjects like cheating teachers and sumo wrestlers. It argues that incentives are the cornerstone of modern life. The authors use data-driven analysis to challenge conventional wisdom and reveal surprising social truths. It is a masterclass in curiosity and unconventional thinking. The book\'s success led to a podcast and several sequels, becoming a cultural phenomenon.', 4, 1, 'Social_Sciences_Freakonomics.jpg', '2026-04-15 06:46:35'),
(32, 'The Tipping Point', 32, '2000', 'Gladwell examines the moment when an idea, trend, or social behavior crosses a threshold and spreads like wildfire. He identifies three key types of people—Connectors, Mavens, and Salesmen—responsible for viral shifts. The book uses case studies ranging from the popularity of Hush Puppies shoes to the drop in NYC crime rates. It is essential for anyone interested in social marketing and behavioral patterns. Gladwell\'s narrative style makes complex sociological concepts feel like a page-turning mystery.', 4, 2, 'Social_Sciences_The_Tipping_Point.jpg', '2026-04-15 06:46:35'),
(33, 'Quiet: The Power of Introverts', 33, '2012', 'This book argues that modern Western culture undervalues introverts, often favoring the \"Extrovert Ideal.\" Cain provides scientific research and personal stories to show how introverts bring unique strengths to leadership and creativity. She discusses the biological differences in how introverts and extroverts process stimulation. The book encourages a shift in how schools and workplaces are designed. It validates the \"quiet\" contributions that often go unnoticed in a loud world.', 4, 3, 'Social_Sciences_Quiet:_The_Power_of_Introverts.jpg', '2026-04-15 06:46:35'),
(34, 'The New Jim Crow', 34, '2010', 'A profound look at the US criminal justice system and how mass incarceration has created a new caste system. Alexander argues that the \"War on Drugs\" has disproportionately targeted Black communities, mirroring historical Jim Crow laws. The book details how a felony record can permanently strip individuals of their rights. It is a call to action for civil rights in the 21st century. The research is rigorous, blending legal history with social statistics.', 4, 4, 'Social_Sciences_The_New_Jim_Crow.jpg', '2026-04-15 06:46:35'),
(35, 'Outliers: The Story of Success', 32, '2008', 'Gladwell investigates why some people achieve extraordinary success while others do not. He moves away from the \"self-made man\" myth, looking instead at culture, family, and timing. The book famously popularized the \"10,000-hour rule,\" suggesting that mastery requires immense practice. Gladwell\'s analysis of why plane crashes happen or why Asian students excel at math is both fascinating and controversial. It\'s a foundational text for understanding social mobility and human performance.', 4, 5, 'Social_Sciences_Outliers:_The_Story_of_Success.jpg', '2026-04-15 06:46:35'),
(36, 'Evicted: Poverty and Profit in the American City', 35, '2016', 'A Pulitzer Prize-winning ethnographic study that follows eight families in Milwaukee as they struggle to keep their homes. Desmond lived among the families and landlords to provide a visceral, firsthand account of the eviction crisis. The book argues that eviction is not just a symptom of poverty, but a cause of it. It exposes the harsh realities of the low-income housing market. The prose is haunting and deeply empathetic, humanizing cold statistics.', 4, 6, 'Social_Sciences_Evicted:_Poverty_and_Profit_in_the_American_City.jpg', '2026-04-15 06:46:35'),
(37, 'The Better Angels of Our Nature', 36, '2011', 'Pinker presents a massive amount of data to argue that violence has actually declined over the course of human history. He examines various forms of violence, from tribal warfare and slavery to judicial torture and homicide. Despite the constant stream of bad news, he argues we are living in the most peaceful era of our species. It is a dense, optimistic, and highly debated work of historical sociology. It provides a data-backed perspective on the long-term progress of human civilization.', 4, 1, 'Social_Sciences_The_Better_Angels_of_Our_Nature.jpg', '2026-04-15 06:46:35'),
(38, 'Factfulness', 37, '2018', 'Rosling identifies ten \"instincts\" that distort our perspective on the world, leading us to believe things are worse than they are. He uses data to show that global health, poverty, and education levels have improved dramatically in recent decades. It is famously a favorite of Bill Gates, who called it one of the most important books he\'s ever read. The writing is clear and uses simple charts to debunk common myths about developing nations. It is a perfect example of how to present complex data to a general audience.', 4, 2, 'Social_Sciences_Factfulness.jpg', '2026-04-15 06:46:35'),
(39, 'Nudge', 38, '2008', 'This book introduces the concept of \"choice architecture\" and how small changes in how options are presented can influence behavior. The authors argue that people are prone to biases and can be \"nudged\" toward better decisions without being forced. Examples include placing healthy food at eye level in cafeterias or making retirement savings an \"opt-out\" choice. The book has been used by governments around the world to design better public policies. It is a foundational text for anyone interested in behavioral economics.', 4, 3, 'Social_Sciences_Nudge.jpg', '2026-04-15 06:46:35'),
(40, 'Invisible Women: Data Bias in a World Designed for Men', 39, '2019', 'This book exposes the \"gender data gap\" and how it affects everything from medical research to the design of car safety features. Pérez argues that because the \"default human\" is usually assumed to be male, women\'s needs are often ignored. She provides examples of how snow-clearing schedules or office temperatures are subtly biased against women. The research is exhaustive and spans urban planning, healthcare, and technology. It is essential for understanding modern sociology and the importance of inclusive design.', 4, 4, 'Social_Sciences_Invisible_Women.jpg', '2026-04-15 06:46:35'),
(41, 'Ways of Seeing', 40, '1972', 'Based on a BBC series, this book changed the way people look at Western oil painting and advertising. Berger argues that the way we see art is influenced by our cultural and political history. He explores how women have been portrayed as \"objects\" to be looked at, a concept later known as the \"male gaze.\" The writing is accessible but deeply philosophical, questioning the very nature of beauty. It remains a classic critique of the ideology hidden within images.', 5, 5, 'Arts_Recreation_Ways_of_Seeing.jpg', '2026-04-15 06:46:35'),
(42, 'The Story of Art', 41, '1950', 'One of the most famous books on art ever written, providing a chronological journey from cave paintings to modernism. Gombrich focuses on the \"problem-solving\" nature of art history, showing how each generation built on the last. The prose is famously clear and avoids unnecessary jargon, making it perfect for beginners. He emphasizes that \"there is no such thing as Art, only artists.\" It has been translated into over 30 languages and sold millions of copies worldwide.', 5, 6, 'Arts_Recreation_The_Story_of_Art.jpg', '2026-04-15 06:46:35'),
(43, 'On Photography', 42, '1977', 'A collection of essays that explores the ethics and aesthetics of photography in modern society. Sontag examines how the act of taking a photo can \"appropriate\" the subject and distance us from reality. She discusses how photography has turned the world into a series of images for consumption. The book questions whether seeing a photograph of a tragedy makes us more empathetic or just desensitizes us. Sontag\'s insights are even more relevant today in the age of smartphones and Instagram.', 5, 1, 'Arts_Recreation_On_Photography.jpg', '2026-04-15 06:46:35'),
(44, 'Basketball (and Other Things)', 43, '2017', 'A humorous and deeply researched book that answers the \"greatest\" and \"weirdest\" questions in basketball history. Serrano uses a fun, conversational tone to debate things like \"Who had the most disrespectful dunk?\" The book is filled with unique illustrations that make it a visual treat. While it focuses on sports, it is a masterclass in modern pop-culture writing. It celebrates the storytelling and drama that make sports a vital part of human life.', 5, 2, 'Arts_Recreation_Basketball_(and_Other_Things).jpg', '2026-04-15 06:46:35'),
(45, 'The Architecture of Happiness', 44, '2006', 'This book explores how the buildings and spaces we live in affect our mood and well-being. De Botton argues that architecture is not just about function, but about expressing the values we aspire to. He discusses how different styles, from classical to modern, communicate different ideas of \"the good life.\" It blends philosophy with art history to make a case for the importance of beauty in daily life. It makes the complex world of urban design feel personal and relevant.', 5, 3, 'Arts_Recreation_The_Architecture_of_Happiness.jpg', '2026-04-15 06:46:35'),
(46, 'Kitchen Confidential', 45, '2000', 'A raw, behind-the-scenes look at the high-pressure world of professional cooking. Bourdain\'s writing is fast-paced, funny, and occasionally shocking, revealing the secrets of New York\'s restaurant scene. The book transformed the public\'s perception of chefs from \"service workers\" to \"rock stars.\" It covers everything from the dangers of ordering fish on Mondays to the deep camaraderie of the kitchen. It is a seminal work in the \"Practical Arts\" of culinary culture.', 5, 4, 'Arts_Recreation_Kitchen_Confidential.jpg', '2026-04-15 06:46:35'),
(47, 'Chronicles, Volume One', 46, '2004', 'A unique memoir by one of the most influential musicians in history, focusing on key moments in his early career. Dylan avoids a typical chronological structure, opting instead for a series of vivid, atmospheric \"snapshots.\" He describes his arrival in New York City and the folk music scene that shaped him. The writing is poetic and mysterious, much like Dylan\'s lyrics themselves. The book was a surprise critical hit, showing that Dylan is as talented a writer as he is a songwriter.', 5, 5, 'Arts_Recreation_Chronicles,_Volume_One.jpg', '2026-04-15 06:46:35'),
(48, 'How Music Works', 47, '2012', 'The former Talking Heads frontman explores the history, science, and business of music. Byrne discusses how the physical space (like a cathedral or a club) shapes the kind of music that is created there. He also looks at the impact of technology, from recording tape to digital streaming, on how we listen. The book is part memoir, part textbook, and part manifesto on the joy of creation. Byrne\'s curiosity is infectious, making complex acoustic theories feel like fun discoveries.', 5, 6, 'Arts_Recreation_How_Music_Works.jpg', '2026-04-15 06:46:35'),
(49, 'The War of Art', 48, '2002', 'A concise and powerful guide for anyone struggling with creative blocks. Pressfield identifies \"Resistance\" as the primary enemy of any artist, writer, or entrepreneur. He describes it as a universal force that tries to stop us from doing our most important work. The book is divided into short, punchy chapters that offer practical strategies for \"going pro\" and overcoming fear. It treats the act of creation as a disciplined battle rather than a mystical occurrence.', 5, 1, 'Arts_Recreation_The_War_of_Art.jpg', '2026-04-15 06:46:35'),
(50, 'Leonardo da Vinci', 49, '2017', 'A comprehensive biography of the ultimate \"Renaissance Man,\" based on thousands of pages from his personal notebooks. Isaacson explores how Leonardo\'s curiosity spanned art, anatomy, engineering, and theater. The book shows how his scientific observations directly influenced his paintings like the Mona Lisa. It humanizes a genius by showing his tendency to leave projects unfinished and his love for spectacle. It argues that creativity comes from the ability to connect different disciplines.', 5, 2, 'Arts_Recreation_Leonardo_da_Vinci.jpg', '2026-04-15 06:46:35'),
(51, 'Meditations', 50, '0000', 'The private journal of the Roman Emperor, never intended for publication, containing his thoughts on Stoic philosophy. He writes about the importance of duty, the brevity of life, and the need to remain calm in the face of chaos. The text is organized into short, powerful aphorisms that serve as practical advice for living. It has been a source of guidance for world leaders, soldiers, and thinkers for nearly two thousand years. It is perhaps the most accessible and \"useful\" work of ancient philosophy.', 6, 3, 'Philosophy_Religion_Meditations.jpg', '2026-04-15 06:46:35'),
(52, 'The Republic', 51, '0000', 'A foundational work of Western philosophy written as a series of dialogues led by Socrates. It explores the definition of justice and the characteristics of an ideal city-state and the ideal individual. The book famously includes the \"Allegory of the Cave,\" which discusses the nature of reality and education. Plato argues that \"Philosopher Kings\" should rule, as they are the only ones with access to true knowledge. Many modern political and educational systems are still responding to the ideas in this book.', 6, 4, 'Philosophy_Religion_The_Republic.jpg', '2026-04-15 06:46:35'),
(53, 'Man\'s Search for Meaning', 52, '1946', 'Part memoir, part psychological treatise, Frankl describes his experiences as a prisoner in Nazi concentration camps. He argues that even in the most horrific circumstances, humans can find meaning through their attitude toward suffering. The second half of the book introduces \"Logotherapy,\" Frankl\'s approach to finding purpose in life. He famously states that \"those who have a \'why\' to live, can bear with almost any \'how\'.\" It offers a profound and hopeful perspective on the resilience of the human spirit.', 6, 5, 'Philosophy_Religion_Mans_Search_for_Meaning.jpg', '2026-04-15 06:46:35'),
(54, 'Thus Spoke Zarathustra', 53, '0000', 'A philosophical novel that introduces Nietzsche\'s most famous concepts, including the \"Übermensch\" (Superman) and the \"Death of God.\" Written in a dense, poetic style, it follows the travels of a prophet named Zarathustra. It critiques traditional morality and calls for a \"reevaluation of all values.\" The book explores the idea of \"Eternal Recurrence\"—the challenge of living your life so that you would be willing to repeat it forever. It pushes the reader to create their own meaning in a world without objective truth.', 6, 6, 'Philosophy_Religion_Thus_Spoke_Zarathustra.jpg', '2026-04-15 06:46:35'),
(55, 'The Varieties of Religious Experience', 54, '1902', 'A pioneering work in the psychology of religion, based on a series of lectures given at the University of Edinburgh. James explores the personal, subjective side of religion rather than institutional dogmas. He examines things like conversion, saintliness, and mysticism through a scientific yet respectful lens. The book argues that the value of a religious experience should be judged by its \"fruits for life.\" It remains a key text for anyone interested in the intersection of belief and the human mind.', 6, 1, 'Philosophy_Religion_The_Varieties_of_Religious_Experience.jpg', '2026-04-15 06:46:35'),
(56, 'The Art of Happiness', 55, '1998', 'A collaboration between a Western psychiatrist and the leader of Tibetan Buddhism to find a path to lasting peace. It argues that happiness is a \"trained skill\" rather than a matter of luck or circumstance. The book combines Buddhist spiritual wisdom with modern psychological principles. It discusses how to handle anxiety, anger, and loss through meditation and compassion. It spent nearly two years on the New York Times bestseller list.', 6, 2, 'Philosophy_Religion_The_Art_of_Happiness.jpg', '2026-04-15 06:46:35'),
(57, 'Sophie\'s World', 56, '1991', 'A novel that serves as a complete history of Western philosophy disguised as a mystery for young readers. A teenage girl named Sophie begins receiving letters that ask \"Who are you?\" and \"Where does the world come from?\" The narrative takes her through the ideas of the Pre-Socratics all the way to existentialism. It became an international bestseller, translated into dozens of languages. It proves that philosophy is a living, breathing part of our everyday lives.', 6, 3, 'Philosophy_Religion_Sophies_World.jpg', '2026-04-15 06:46:35'),
(58, 'Zen and the Art of Motorcycle Maintenance', 57, '1974', 'A fictionalized autobiography that follows a father and son on a motorcycle trip across America. Along the way, the narrator delivers lectures on the philosophy of \"Quality\" and the split between romantic and classic thinking. It explores the relationship between humanity and technology, using motorcycle repair as a metaphor for mental health and logic. The book is deeply meditative, dealing with themes of madness and identity. It became a cult classic of the 1970s for its unique \"practical philosophy.\"', 6, 4, 'Philosophy_Religion_Zen_and_the_Art_of_Motorcycle_Maintenance.jpg', '2026-04-15 06:46:35'),
(59, 'Beyond Good and Evil', 53, '0000', 'Nietzsche expands on earlier themes in a more direct, analytical prose style. He critiques past philosophers for their \"prejudices\" and their search for \"absolute truth.\" The book introduces the \"Will to Power\" as the fundamental driving force of human beings. He famously warns that \"he who fights with monsters might take care lest he thereby become a monster.\" It is a scathing attack on the modern world\'s reliance on democracy and Christian morality.', 6, 5, 'Philosophy_Religion_Beyond_Good_and_Evil.jpg', '2026-04-15 06:46:35'),
(60, 'The Joy of Cooking', 58, '1931', 'Often called the \"Bible of American Cooking,\" this book has taught millions how to navigate a kitchen. It covers everything from basic egg preparation to complex butchery and preservation techniques. The book is famous for its \"action method,\" where ingredients are listed within the steps of the recipe. Beyond recipes, it explains the science of ingredients and the \"why\" behind cooking methods. It remains a staple wedding gift and a cornerstone of household management.', 7, 6, 'Practical_Lifestyle_The_Joy_of_Cooking.jpg', '2026-04-15 06:46:35'),
(61, 'Atomic Habits', 59, '2018', 'This book provides a practical framework for improving every day by focusing on tiny, \"atomic\" changes. Clear argues that goals are less important than the systems we build to achieve them. He introduces the \"Four Laws of Behavior Change\": make it obvious, attractive, easy, and satisfying. The book blends biology, psychology, and neuroscience to explain why habits stick or fail. It has become a global bestseller for its simple yet effective approach to personal growth.', 7, 1, 'Practical_Lifestyle_Atomic_Habits.jpg', '2026-04-15 06:46:35'),
(62, 'The Elements of Style', 60, '1918', 'A tiny book with a massive impact, this is the essential guide to writing clear and concise English. It outlines fundamental rules of usage and principles of composition, such as \"omit needless words.\" The book encourages writers to be direct and avoid the \"phoniness\" of over-complicated prose. It is widely used in journalism and creative writing courses as a standard reference. It is a masterclass in how to communicate ideas effectively with minimal friction.', 7, 2, 'Practical_Lifestyle_The_Elements_of_Style.jpg', '2026-04-15 06:46:35'),
(63, 'How to Win Friends and Influence People', 61, '1936', 'One of the first and most famous self-help books, focusing on interpersonal skills and business etiquette. Carnegie argues that success comes 15% from professional knowledge and 85% from \"the ability to express ideas and arouse enthusiasm.\" The book provides timeless advice, such as remembering people\'s names and making others feel important. It has sold over 30 million copies and remains a top recommendation for leadership. It is the foundation of the modern \"People Skills\" lifestyle category.', 7, 3, 'Practical_Lifestyle_How_to_Win_Friends_and_Influence_People.jpg', '2026-04-15 06:46:35'),
(64, 'The Life-Changing Magic of Tidying Up', 62, '2011', 'This book sparked a global movement toward minimalism and organized living. Kondo\'s philosophy centers on the idea of only keeping items that \"spark joy\" in your heart. It provides a specific category-based system for decluttering, starting with clothes and ending with sentimental items. The book treats the home as a sacred space and encourages a mindful relationship with our possessions. It has been praised for its psychological benefits, reducing stress through a clean environment.', 7, 4, 'Practical_Lifestyle_The_Life-Changing_Magic_of_Tidying_Up.jpg', '2026-04-15 06:46:35'),
(65, 'Getting Things Done', 63, '2001', 'This is the ultimate manual for personal productivity and time management in the information age. Allen\'s system is based on moving tasks out of the mind and into an external \"trusted system.\" He introduces the \"workflow diagram\" which includes stages like Capture, Clarify, Organize, Reflect, and Engage. The book argues that \"your mind is for having ideas, not holding them.\" It provides a logical, almost algorithmic approach to handling daily responsibilities.', 7, 5, 'Practical_Lifestyle_Getting_Things_Done.jpg', '2026-04-15 06:46:35'),
(66, 'The 4-Hour Chef', 64, '2012', 'While technically a cookbook, this is actually a guide to \"meta-learning\" through the lens of cooking. Ferriss uses the kitchen to teach readers how to deconstruct any skill and master it quickly. It covers the \"DiSSS\" method: Deconstruction, Selection, Sequencing, and Stakes. The book moves from \"The Domestic\" (basic skills) to \"The Scientist\" (molecular gastronomy). It encourages readers to treat life as an experiment and themselves as the primary subject.', 7, 6, 'Practical_Lifestyle_The_4-Hour_Chef.jpg', '2026-04-15 06:46:35'),
(67, 'Why We Sleep', 65, '2017', 'This book explores the vital importance of sleep for our physical and mental health. Walker, a neuroscientist, examines how sleep affects everything from learning and memory to the immune system and longevity. He provides practical advice on how to improve sleep quality, such as maintaining a cool room and avoiding blue light. It debunks the myth that we can \"get by\" on four or five hours of sleep without consequences. It has changed the daily routines of millions.', 7, 1, 'Practical_Lifestyle_Why_We_Sleep.jpg', '2026-04-15 06:46:35'),
(68, 'Think and Grow Rich', 66, '1937', 'Written during the Great Depression, this book examines the psychological habits of the world\'s most successful people. Hill spent 20 years interviewing figures like Andrew Carnegie and Henry Ford to find a \"philosophy of success.\" The book emphasizes the power of thought and the importance of having a \"definite chief aim.\" It introduces concepts like the \"Master Mind\" group and the importance of persistence. It remains one of the best-selling business books of all time.', 7, 2, 'Practical_Lifestyle_Think_and_Grow_Rich.jpg', '2026-04-15 06:46:35'),
(69, 'Salt, Fat, Acid, Heat', 67, '2017', 'This book simplifies the entire world of cooking into just four basic elements. Nosrat argues that if you master these four pillars, you can cook anything without needing a strict recipe. \"Salt\" enhances flavor; \"Fat\" delivers flavor and creates texture; \"Acid\" balances flavor; and \"Heat\" determines texture. The book is filled with charming illustrations rather than photos, focusing on the concepts rather than the final look. It has been adapted into a popular Netflix series.', 7, 3, 'Practical_Lifestyle_Salt_Fat_Acid_Heat.jpg', '2026-04-15 06:46:35');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `created_at`) VALUES
(1, 'Fiction & Literature', 'Novels, short stories, and poetry. Includes everything from contemporary fiction to classic literature.', '2026-04-15 06:46:35'),
(2, 'Science & Technology', 'Medicine, engineering, biology, and computer science. This covers the technical and empirical fields.', '2026-04-15 06:46:35'),
(3, 'History & Geography', 'Historical accounts, biographies of historical figures, and world travel/geography.', '2026-04-15 06:46:35'),
(4, 'Social Sciences', 'Sociology, psychology, economics, and political science. Books about how human society functions.', '2026-04-15 06:46:35'),
(5, 'Arts & Recreation', 'Architecture, music, cinema, sports, and photography. Focuses on human creativity and leisure.', '2026-04-15 06:46:35'),
(6, 'Philosophy & Religion', 'Ethics, logic, religious texts, and the study of belief systems and thought.', '2026-04-15 06:46:35'),
(7, 'Practical Arts & Lifestyle', 'Cookbooks, self-help, DIY, and craft books. Essential \"how-to\" knowledge for daily life.', '2026-04-15 06:46:35');

-- --------------------------------------------------------

--
-- Table structure for table `libraries`
--

CREATE TABLE `libraries` (
  `id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `address` varchar(300) DEFAULT NULL,
  `opening_hours` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `libraries`
--

INSERT INTO `libraries` (`id`, `name`, `address`, `opening_hours`, `created_at`) VALUES
(1, 'Bibliothèque nationale de France (BnF) - François-Mitterrand', 'Quai François Mauriac, 75706 Paris', 'Monday: 2:00 PM – 8:00 PM\nTuesday to Saturday: 9:00 AM – 8:00 PM\nSunday: 1:00 PM – 7:00 PM', '2026-04-15 06:46:35'),
(2, 'Bibliothèque publique d\'information (BPI)', 'Place Georges-Pompidou, 75004 Paris', 'Monday, Wednesday, Thursday, Friday: 12:00 PM – 10:00 PM\nSaturday, Sunday: 11:00 AM – 10:00 PM\nTuesday: Closed', '2026-04-15 06:46:35'),
(3, 'Bibliothèque Sainte-Geneviève', '10 Place du Panthéon, 75005 Paris', 'Monday to Saturday: 10:00 AM – 10:00 PM\nSunday: Closed', '2026-04-15 06:46:35'),
(4, 'Bibliothèque Mazarine', '23 Quai de Conti, 75006 Paris', 'Monday to Friday: 10:00 AM – 6:00 PM\nSaturday: 10:00 AM – 5:00 PM\nSunday: Closed', '2026-04-15 06:46:35'),
(5, 'Bibliothèque de l\'Hôtel de Ville', '5 Rue de Lobau, 75004 Paris', 'Monday to Friday: 9:30 AM – 6:00 PM\nSaturday & Sunday: Closed', '2026-04-15 06:46:35'),
(6, 'Bibliothèque Marguerite Durand', '92 Avenue de France, 75013 Paris', 'Tuesday to Saturday: 2:00 PM – 6:00 PM\nSunday & Monday: Closed', '2026-04-15 06:46:35');

-- --------------------------------------------------------

--
-- Table structure for table `requests`
--

CREATE TABLE `requests` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `book_name` varchar(250) NOT NULL,
  `short_description` text DEFAULT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `requests`
--

INSERT INTO `requests` (`id`, `username`, `email`, `book_name`, `short_description`, `submitted_at`) VALUES
(1, 'Oumar', 'faroukabdullahi98@gmail.com', 'Everything is Fucked', 'A Book About Hope is the third book by American blogger and author Mark Manson, published in 2019.', '2026-04-18 15:32:37');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_users`
--
ALTER TABLE `admin_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `authors`
--
ALTER TABLE `authors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`),
  ADD KEY `author_id` (`author_id`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `library_id` (`library_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `libraries`
--
ALTER TABLE `libraries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `requests`
--
ALTER TABLE `requests`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_users`
--
ALTER TABLE `admin_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `authors`
--
ALTER TABLE `authors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=68;

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=70;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `libraries`
--
ALTER TABLE `libraries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `requests`
--
ALTER TABLE `requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `books`
--
ALTER TABLE `books`
  ADD CONSTRAINT `books_ibfk_1` FOREIGN KEY (`author_id`) REFERENCES `authors` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `books_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `books_ibfk_3` FOREIGN KEY (`library_id`) REFERENCES `libraries` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
