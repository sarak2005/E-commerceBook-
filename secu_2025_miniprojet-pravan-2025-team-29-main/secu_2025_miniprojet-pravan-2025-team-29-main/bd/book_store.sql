

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE DATABASE IF NOT EXISTS `book_store` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `book_store`;



CREATE TABLE `author` (
  `author_id` int(11) NOT NULL,
  `person_id` int(11) NOT NULL,
  `bio` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


CREATE TABLE `books` (
  `book_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `author_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) DEFAULT 0,
  `publication_year` year(4) DEFAULT NULL,
  `isbn` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



CREATE TABLE `book_supplier` (
  `book_id` int(11) NOT NULL,
  `supplier_id` int(11) NOT NULL,
  `purchase_price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



CREATE TABLE `category` (
  `category_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `parent_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `order_date` datetime DEFAULT current_timestamp(),
  `status` enum('Pending','Shipped','Cancelled') DEFAULT 'Pending',
  `total` decimal(10,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



CREATE TABLE `order_details` (
  `order_detail_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `unit_price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



CREATE TABLE `person` (
  `person_id` int(11) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone_num` varchar(20) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



INSERT INTO `person` (`person_id`, `first_name`, `last_name`, `email`, `phone_num`, `date_of_birth`) VALUES
(1, 'Ali', 'Ben Salah', 'ali.bensalah@gmail.com', '+213550123456', '1998-04-12'),
(2, 'Sara', 'Kacem', 'sara.kacem@gmail.com', '+213661234567', '2000-09-21'),
(3, 'Youssef', 'Amrani', 'youssef.amrani@gmail.com', '+212612345678', '1997-01-03'),
(4, 'Nadia', 'Belkacem', 'nadia.belkacem@gmail.com', NULL, '1999-07-15'),
(5, 'Karim', 'Toumi', 'karim.toumi@gmail.com', '+213770987654', '1996-11-30'),
(6, 'Amel', 'Cherif', 'amel.cherif@gmail.com', '+213560112233', '2001-05-08'),
(7, 'Mohamed', 'Bensaid', 'm.bensaid@gmail.com', '+213540998877', '1995-02-19'),
(8, 'Fatima', 'Zahraoui', 'fatima.z@gmail.com', NULL, '2002-12-01'),
(9, 'Rachid', 'Mansouri', 'rachid.m@gmail.com', '+212699887766', '1994-06-27'),
(10, 'Salma', 'El Fassi', 'salma.elfassi@gmail.com', '+212655443322', '1998-10-10'),
(11, 'John', 'Martin', 'john.martin@mail.com', '+33612345678', '1990-03-14'),
(12, 'Emma', 'Dupont', 'emma.dupont@mail.com', NULL, '1992-08-22'),
(13, 'Lucas', 'Bernard', 'lucas.bernard@mail.com', '+33698765432', '1995-01-18'),
(14, 'Claire', 'Moreau', 'claire.moreau@mail.com', '+33644556677', '1993-09-05'),
(15, 'Thomas', 'Petit', 'thomas.petit@mail.com', NULL, '1989-12-28'),
(16, 'Ahmed', 'Hassan', 'ahmed.hassan@gmail.com', '+201012345678', '1991-06-11'),
(17, 'Mariam', 'Youssef', 'mariam.y@gmail.com', NULL, '1997-04-25'),
(18, 'Omar', 'Khan', 'omar.khan@gmail.com', '+923001234567', '1994-02-09'),
(19, 'Aisha', 'Rahman', 'aisha.rahman@gmail.com', NULL, '1999-11-17'),
(20, 'David', 'Smith', 'david.smith@mail.com', '+447911223344', '1988-07-04'),
(21, 'Sophia', 'Brown', 'sophia.brown@mail.com', NULL, '1996-05-30');



CREATE TABLE `supplier` (
  `supplier_id` int(11) NOT NULL,
  `person_id` int(11) NOT NULL,
  `company_name` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `person_id` int(11) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('client','admin') DEFAULT 'client',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


ALTER TABLE `author`
  ADD PRIMARY KEY (`author_id`),
  ADD KEY `person_id` (`person_id`);


ALTER TABLE `books`
  ADD PRIMARY KEY (`book_id`),
  ADD UNIQUE KEY `idx_books_isbn` (`isbn`),
  ADD KEY `idx_books_title` (`title`),
  ADD KEY `idx_books_author` (`author_id`),
  ADD KEY `idx_books_category` (`category_id`);


ALTER TABLE `book_supplier`
  ADD PRIMARY KEY (`book_id`,`supplier_id`),
  ADD KEY `supplier_id` (`supplier_id`);


ALTER TABLE `category`
  ADD PRIMARY KEY (`category_id`),
  ADD KEY `parent_id` (`parent_id`),
  ADD KEY `idx_category_name` (`name`);


ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `user_id` (`user_id`);


ALTER TABLE `order_details`
  ADD PRIMARY KEY (`order_detail_id`),
  ADD KEY `book_id` (`book_id`),
  ADD KEY `idx_order_details_order` (`order_id`);

ALTER TABLE `person`
  ADD PRIMARY KEY (`person_id`);


ALTER TABLE `supplier`
  ADD PRIMARY KEY (`supplier_id`),
  ADD KEY `person_id` (`person_id`);


ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `person_id` (`person_id`);


ALTER TABLE `author`
  MODIFY `author_id` int(11) NOT NULL AUTO_INCREMENT;


ALTER TABLE `books`
  MODIFY `book_id` int(11) NOT NULL AUTO_INCREMENT;


ALTER TABLE `category`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT;


ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT;


ALTER TABLE `order_details`
  MODIFY `order_detail_id` int(11) NOT NULL AUTO_INCREMENT;


ALTER TABLE `person`
  MODIFY `person_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;


ALTER TABLE `supplier`
  MODIFY `supplier_id` int(11) NOT NULL AUTO_INCREMENT;


ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT;


ALTER TABLE `author`
  ADD CONSTRAINT `author_ibfk_1` FOREIGN KEY (`person_id`) REFERENCES `person` (`person_id`) ON DELETE CASCADE;


ALTER TABLE `books`
  ADD CONSTRAINT `books_ibfk_1` FOREIGN KEY (`author_id`) REFERENCES `author` (`author_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `books_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `category` (`category_id`);


ALTER TABLE `book_supplier`
  ADD CONSTRAINT `book_supplier_ibfk_1` FOREIGN KEY (`book_id`) REFERENCES `books` (`book_id`),
  ADD CONSTRAINT `book_supplier_ibfk_2` FOREIGN KEY (`supplier_id`) REFERENCES `supplier` (`supplier_id`);


ALTER TABLE `category`
  ADD CONSTRAINT `category_ibfk_1` FOREIGN KEY (`parent_id`) REFERENCES `category` (`category_id`);


ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;


ALTER TABLE `order_details`
  ADD CONSTRAINT `order_details_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_details_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`book_id`) ON DELETE CASCADE;


ALTER TABLE `supplier`
  ADD CONSTRAINT `supplier_ibfk_1` FOREIGN KEY (`person_id`) REFERENCES `person` (`person_id`);

ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`person_id`) REFERENCES `person` (`person_id`) ON DELETE CASCADE;
COMMIT;



ALTER TABLE books ADD image VARCHAR(255) DEFAULT 'default.jpg';


INSERT INTO person (first_name, last_name, email) VALUES
('Albert', 'Camus', 'camus@author.com'),
('George', 'Orwell', 'orwell@author.com'),
('Dan', 'Brown', 'danbrown@author.com'),
('J.K', 'Rowling', 'rowling@author.com'),
('Jules', 'Verne', 'verne@author.com'),
('Stephen', 'Hawking', 'hawking@author.com'),
('Robert', 'Martin', 'unclebob@author.com'),
('Yuval', 'Harari', 'harari@author.com'),
('Carl', 'Sagan', 'sagan@author.com'),
('Paulo', 'Coelho', 'coelho@author.com'),
('Isaac', 'Asimov', 'asimov@author.com'),
('Victor', 'Hugo', 'hugo@author.com'),
('Franz', 'Kafka', 'kafka@author.com'),
('Friedrich', 'Nietzsche', 'nietzsche@author.com'),
('Agatha', 'Christie', 'christie@author.com');

INSERT INTO author (person_id)
SELECT person_id FROM person;



INSERT INTO category (name) VALUES
('Roman'),
('Philosophie'),
('Science'),
('Histoire'),
('Développement personnel'),
('Informatique'),
('Fantaisie'),
('Policier'),
('Jeunesse'),
('Biographie'),
('Science-fiction'),
('Poésie'),
('Économie'),
('Psychologie');






INSERT INTO books
(title, author_id, category_id, price, stock, publication_year, isbn, image)
VALUES

('L’Étranger', 22, 1, 18.90, 40, 1942, '9782070360024', 'book1.jpg'),
('La Peste', 22, 1, 19.50, 35, 1947, '9782070360420', 'book2.jpg'),


('1984', 23, 11, 22.00, 50, 1949, '9780451524935', 'book3.jpg'),
('Animal Farm', 23, 11, 14.50, 60, 1945, '9780451526342', 'book4.jpg'),


('Le Crime de l’Orient-Express', 36, 8, 22.00, 30, 1934, '9780007119318', 'book5.jpg'),
('Dix petits nègres', 36, 8, 18.50, 55, 1939, '9780007136834', 'book6.jpg'),


('Harry Potter à l’école des sorciers', 25, 9, 26.90, 70, 1997, '9780747532699', 'book7.jpg'),
('Harry Potter et la Chambre des secrets', 25, 9, 27.90, 65, 1998, '9780747538493', 'book8.jpg'),


('Voyage au centre de la Terre', 26, 11, 20.00, 40, 1864, '9782253004226', 'book9.jpg'),
('L’Île mystérieuse', 26, 11, 21.00, 35, 1874, '9782253004257', 'book10.jpg'),


('Une brève histoire du temps', 27, 3, 24.99, 20, 1988, '9780553380163', 'book11.jpg'),


('Clean Code', 28, 6, 39.99, 15, 2008, '9780132350884', 'book12.jpg'),
('Clean Architecture', 28, 6, 42.00, 12, 2017, '9780134494166', 'book13.jpg'),


('Sapiens', 29, 5, 27.90, 22, 2011, '9780062316097', 'book14.jpg'),
('Homo Deus', 29, 5, 28.90, 18, 2016, '9782226257017', 'book15.jpg'),


('Cosmos', 30, 3, 31.00, 12, 1980, '9780345539434', 'book16.jpg'),


('L’Alchimiste', 31, 14, 17.90, 45, 1988, '9780061122415', 'book17.jpg'),


('Fondation', 32, 11, 23.00, 40, 1951, '9782070360536', 'book18.jpg'),


('Les Misérables', 33, 1, 34.00, 25, 1862, '9782253004225', 'book19.jpg'),


('Le Procès', 34, 1, 19.00, 30, 1925, '9782070360505', 'book20.jpg');

INSERT INTO person (first_name, last_name, email) 
VALUES ('admin', 'Admin', 'maroua2006@gmail.com');                                                                     INSERT INTO users (person_id, email, password_hash, role)
VALUES (37, 'maroua2026@gmail.com', '$2a$12$1zSY.oU.qa3drdn/nmZuXetZyMnMKdL3pdD2DnT/H6hwnV8PYjxJi', 'admin');