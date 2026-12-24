-- Execute somente em um banco de demonstração novo.
CREATE TABLE IF NOT EXISTS usuarios (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(120) NOT NULL,
  email VARCHAR(254) NOT NULL UNIQUE,
  senha VARCHAR(255) NOT NULL,
  data_nasc DATE NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
