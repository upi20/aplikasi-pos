CREATE TABLE `services` (
  `id` int PRIMARY KEY,
  `title` varchar(255),
  `description` varchar(255)
);

CREATE TABLE `clients` (
  `id` int PRIMARY KEY,
  `title` varchar(255),
  `foto` varchar(255)
);

CREATE TABLE `client_project` (
  `id` int PRIMARY KEY,
  `client_id` int,
  `title` varchar(255),
  `foto` varchar(255)
);

CREATE TABLE `articles` (
  `id` int PRIMARY KEY,
  `title` varchar(255),
  `description` varchar(255),
  `date` date,
  `link` varchar(255)
);

ALTER TABLE `client_project` ADD FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`);
