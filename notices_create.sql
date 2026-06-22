CREATE TABLE notices (
  id bigint unsigned NOT NULL AUTO_INCREMENT,
  title varchar(255) NOT NULL,
  category varchar(255) DEFAULT NULL,
  short text DEFAULT NULL,
  details text DEFAULT NULL,
  date date DEFAULT NULL,
  image text DEFAULT NULL,
  is_urgent tinyint(1) NOT NULL DEFAULT 0,
  description text DEFAULT NULL,
  created_at timestamp NULL DEFAULT NULL,
  updated_at timestamp NULL DEFAULT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
